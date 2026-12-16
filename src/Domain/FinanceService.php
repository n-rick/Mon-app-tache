<?php
declare(strict_types=1);

namespace App\Domain;

use App\Dto\ResumeFinancierDto;
use App\Entity\Journal;
use App\Entity\Periode;
use App\Entity\Utilisateur;
use App\Enum\TypeJournalEnum;
use App\Repository\JournalRepository;
use App\Repository\PeriodeRepository;
use Doctrine\ORM\EntityManagerInterface;

final class FinanceService
{
	public function __construct(
		private readonly EntityManagerInterface $em,
		private readonly PeriodeRepository $periodeRepository,
		private readonly JournalRepository $journalRepository,
		private readonly ConfigurationService $configurationService
	) {
	}

	public function ouvrirPeriode(
		Utilisateur $user,
		?\DateTimeInterface $ref = null
	): Periode {
		$ref = $ref ?? new \DateTimeImmutable();
		$config = $this->configurationService->getConfiguration();
		$debut = $this->configurationService->getDebutCycle($ref);
		$fin = $this->configurationService->getFinCycle($ref);

		$periode = $this->periodeRepository->findOneBy([
			"utilisateur" => $user,
			"dateDebut" => new \DateTime($debut->format("Y-m-d")),
		]);

		if ($periode) {
			if (!$periode->isEstCloture()) {
				throw new \DomainException(
					"La période du {$debut->format(
						"d/m/Y"
					)} est déjà ouverte pour {$user->getPrenom()}."
				);
			}
			return $this->rouvrirPeriode($periode);
		}

		$periode = new Periode();
		$periode->setUtilisateur($user);
		$periode->setDateDebut(new \DateTime($debut->format("Y-m-d")));
		$periode->setDateFin(new \DateTime($fin->format("Y-m-d")));
		$periode->setMontantBase($config->getMontantBaseDefaut());
		$periode->setEstCloture(false);
		$periode->setMontantFinal(null);
		$this->em->persist($periode);

		$user->setSoldeActuel($config->getMontantBaseDefaut());

		$this->em->flush();
		return $periode;
	}

	public function rouvrirPeriode(Periode $periode): Periode
	{
		if (!$periode->isEstCloture()) {
			throw new \DomainException("Cette période n'est pas clôturée.");
		}

		$periode->setEstCloture(false);
		$periode->setMontantFinal(null);

		$resume = $this->getResumePeriode($periode);
		$periode->getUtilisateur()->setSoldeActuel($resume->soldeActuel);

		$this->em->flush();
		return $periode;
	}

	public function cloturerPeriode(Periode $periode): Periode
	{
		if ($periode->isEstCloture()) {
			throw new \DomainException("Cette période est déjà clôturée.");
		}

		$resume = $this->getResumePeriode($periode);
		$periode->setMontantFinal($resume->soldeActuel);
		$periode->setEstCloture(true);

		$periode->getUtilisateur()->setSoldeActuel("0.00");

		$this->em->flush();
		return $periode;
	}

	public function getResumePeriodeCourante(
		Utilisateur $user,
		?\DateTimeInterface $ref = null
	): ResumeFinancierDto {
		$ref = $ref ?? new \DateTimeImmutable();
		$debut = $this->configurationService->getDebutCycle($ref);
		$fin = $this->configurationService->getFinCycle($ref);

		$periode = $this->periodeRepository->findOneBy([
			"utilisateur" => $user,
			"dateDebut" => new \DateTime($debut->format("Y-m-d")),
		]);

		if (!$periode) {
			$config = $this->configurationService->getConfiguration();

			return new ResumeFinancierDto(
				dateDebut: $debut->format("Y-m-d"),
				dateFin: $fin->format("Y-m-d"),
				libelle: null,
				montantBase: $config->getMontantBaseDefaut(),
				totalMalus: "0.00",
				totalBonus: "0.00",
				soldeActuel: $config->getMontantBaseDefaut(),
				estCloture: false,
				montantFinal: null
			);
		}

		return $this->getResumePeriode($periode);
	}

	public function getResumePeriode(Periode $periode): ResumeFinancierDto
	{
		$debut = \DateTimeImmutable::createFromInterface(
			$periode->getDateDebut()
		)->setTime(0, 0, 0);
		$fin = \DateTimeImmutable::createFromInterface(
			$periode->getDateFin()
		)->setTime(23, 59, 59);

		$journaux = $this->journalRepository
			->createQueryBuilder("j")
			->where("j.utilisateur = :user")
			->andWhere("j.dateOperation BETWEEN :debut AND :fin")
			->setParameter("user", $periode->getUtilisateur())
			->setParameter("debut", $debut)
			->setParameter("fin", $fin)
			->getQuery()
			->getResult();

		$totalBonus = 0.0;
		$totalMalus = 0.0;

		foreach ($journaux as $journal) {
			$montant = (float) $journal->getMontant();
			if ($montant > 0) {
				$totalBonus += $montant;
			} elseif ($montant < 0) {
				$totalMalus += abs($montant);
			}
		}

		$base = (float) $periode->getMontantBase();
		$solde = max(0.0, $base + $totalBonus - $totalMalus);

		return new ResumeFinancierDto(
			dateDebut: $periode->getDateDebut()->format("Y-m-d"),
			dateFin: $periode->getDateFin()->format("Y-m-d"),
			libelle: $periode->getLibelle(),
			montantBase: number_format($base, 2, ".", ""),
			totalMalus: number_format($totalMalus, 2, ".", ""),
			totalBonus: number_format($totalBonus, 2, ".", ""),
			soldeActuel: number_format($solde, 2, ".", ""),
			estCloture: $periode->isEstCloture(),
			montantFinal: $periode->getMontantFinal()
		);
	}

	public function ajouterMouvementManuel(
		Utilisateur $user,
		string $type,
		string $montant,
		string $motif
	): void {
		$montantAbs = abs((float) $montant);

		if ($type === "BONUS") {
			$this->crediter(
				$user,
				(string) $montantAbs,
				TypeJournalEnum::PRIME,
				"Bonus : " . $motif
			);
		} elseif ($type === "MALUS") {
			$this->debiter(
				$user,
				(string) $montantAbs,
				TypeJournalEnum::PENALITE,
				"Malus : " . $motif
			);
		}
	}

	public function crediter(
		Utilisateur $user,
		string $montant,
		TypeJournalEnum $type,
		string $description
	): void {
		$montant = abs((float) $montant);
		if ($montant <= 0) {
			return;
		}

		$nouveauSolde = max(0.0, (float) $user->getSoldeActuel() + $montant);
		$user->setSoldeActuel(number_format($nouveauSolde, 2, ".", ""));

		$journal = new Journal();
		$journal->setUtilisateur($user);
		$journal->setDateOperation(new \DateTime());
		$journal->setMontant(number_format($montant, 2, ".", ""));
		$journal->setType($type);
		$journal->setDescription($description);

		$this->em->persist($journal);
		$this->em->flush();
	}

	public function debiter(
		Utilisateur $user,
		string $montantDemande,
		TypeJournalEnum $type,
		string $description
	): void {
		$soldeActuel = (float) $user->getSoldeActuel();
		$montantDemande = abs((float) $montantDemande);

		$montantEffectif = min($soldeActuel, $montantDemande);
		if ($montantEffectif <= 0) {
			return;
		}

		$nouveauSolde = max(0.0, $soldeActuel - $montantEffectif);
		$user->setSoldeActuel(number_format($nouveauSolde, 2, ".", ""));

		$journal = new Journal();
		$journal->setUtilisateur($user);
		$journal->setDateOperation(new \DateTime());
		$journal->setMontant(number_format(-$montantEffectif, 2, ".", ""));
		$journal->setType($type);
		$journal->setDescription($description);

		$this->em->persist($journal);
		$this->em->flush();
	}
}
