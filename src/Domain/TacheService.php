<?php

declare(strict_types=1);

namespace App\Domain;

use App\Entity\TachePlanifiee;
use App\Entity\Utilisateur;
use App\Enum\StatutTacheEnum;
use App\Enum\TypeJournalEnum;
use App\Repository\StatutTacheRepository;
use App\Repository\TachePlanifieeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class TacheService
{
	public function __construct(
		private readonly TachePlanifieeRepository $tacheRepository,
		private readonly StatutTacheRepository $statutRepository,
		private readonly EntityManagerInterface $em,
		private readonly FinanceService $financeService
	) {}

	/**
	 * Summary of demarrer
	 * @param int $tacheId
	 * @param Utilisateur|null $user
	 * @throws NotFoundHttpException
	 * @throws \DomainException
	 * @return object
	 */
	public function demarrer(int $tacheId, ?Utilisateur $user = null): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);
		if (!$tache) {
			throw new NotFoundHttpException('Tâche introuvable');
		}
		$this->verifierProprietaire($tache, $user);

		// Règle métier : on ne peut démarrer qu'une tâche "À FAIRE"
		if ($tache->getStatut()->getCode() !== StatutTacheEnum::A_FAIRE->value) {
			throw new \DomainException("Cette tâche ne peut pas être démarrée.");
		}

		// On récupère le statut "EN_COURS" en base
		$statutEnCours = $this->statutRepository->findOneBy([
			"code" => StatutTacheEnum::EN_COURS->value,
		]);

		$tache->setStatut($statutEnCours);
		$this->em->flush();

		return $tache;
	}

	/**
	 * Summary of terminer
	 * @param int $tacheId
	 * @throws NotFoundHttpException
	 * @throws \DomainException
	 * @return object
	 */
	public function terminer(int $tacheId, ?Utilisateur $user = null): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);
		if (!$tache) {
			throw new NotFoundHttpException('Tâche introuvable');
		}
		$this->verifierProprietaire($tache, $user);

		// Règle métier : on ne peut terminer qu'une tâche "EN COURS"
		if ($tache->getStatut()->getCode() !== StatutTacheEnum::EN_COURS->value) {
			throw new \DomainException("Cette tâche ne peut pas être terminée.");
		}

		$statutAValider = $this->statutRepository->findOneBy([
			"code" => StatutTacheEnum::A_VALIDER->value,
		]);

		$tache->setStatut($statutAValider);
		$this->em->flush();

		return $tache;
	}

	/** @return TachePlanifiee[] */
	public function getTachesAValider(): array
	{
		return $this->tacheRepository
			->createQueryBuilder("t")
			->join("t.statut", "s")
			->where("s.code = :statut")
			->setParameter("statut", StatutTacheEnum::A_VALIDER->value)
			->orderBy("t.datePrevue", "ASC")
			->getQuery()
			->getResult();
	}

	/**
	 * Summary of valider
	 * @param int $tacheId
	 * @throws NotFoundHttpException
	 * @throws \DomainException
	 * @return object
	 */
	public function valider(int $tacheId): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);

		if (!$tache) {
			throw new NotFoundHttpException('Tâche introuvable');
		}

		if ($tache->getStatut()->getCode() !== StatutTacheEnum::A_VALIDER->value) {
			throw new \DomainException('Cette tâche n\'est pas en attente de validation.');
		}

		$statutValide = $this->statutRepository->findOneBy(['code' => StatutTacheEnum::VALIDE->value]);
		$tache->setStatut($statutValide);

		$this->em->flush();
		return $tache;
	}

	/**
	 * Summary of marquerARefaire
	 * @param int $tacheId
	 * @param mixed $penaliteEnum
	 * @throws NotFoundHttpException
	 * @throws \DomainException
	 * @return object
	 */
	public function marquerARefaire(int $tacheId, ?\App\Enum\PenaliteEnum $penaliteEnum = null): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);

		if (!$tache) {
			throw new NotFoundHttpException('Tâche introuvable');
		}

		if ($tache->getStatut()->getCode() !== StatutTacheEnum::A_VALIDER->value) {
			throw new \DomainException('Cette tâche ne peut pas être marquée à refaire.');
		}

		$statutARefaire = $this->statutRepository->findOneBy(['code' => StatutTacheEnum::A_REFAIRE->value]);
		$tache->setStatut($statutARefaire);

		// Détermination du montant du malus
		$montantMalus = 0.0;
		if ($penaliteEnum !== null) {
			$montantMalus = abs($penaliteEnum->montant());
			$tache->setPenalite($penaliteEnum);
		} else {
			// Sinon, on utilise le montant par défaut défini sur le modèle de tâche
			$montantMalus = abs((float) ($tache->getModeleTache()->getMontant() ?? '0.00'));
		}

		if ($montantMalus > 0) {
			foreach ($tache->getAssignations() as $enfant) {
				$this->financeService->debiter(
					$enfant,
					(string) $montantMalus,
					TypeJournalEnum::PENALITE,
					'Malus : ' . $tache->getModeleTache()->getNom() . ' du ' . $tache->getDatePrevue()->format('d/m/Y')
				);
			}
		}

		$this->em->flush();
		return $tache;
	}

	/**
	 * Summary of reprendre
	 * @param int $tacheId
	 * @param Utilisateur|null $user
	 * @throws NotFoundHttpException
	 * @throws \DomainException
	 * @return object
	 */
	public function reprendre(int $tacheId, ?Utilisateur $user = null): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);
		if (!$tache) {
			throw new NotFoundHttpException('Tâche introuvable');
		}
		$this->verifierProprietaire($tache, $user);

		if ($tache->getStatut()->getCode() !== StatutTacheEnum::A_REFAIRE->value) {
			throw new \DomainException(
				'Seule une tâche "À refaire" peut être reprise.'
			);
		}

		$statutEnCours = $this->statutRepository->findOneBy([
			"code" => StatutTacheEnum::EN_COURS->value,
		]);
		$tache->setStatut($statutEnCours);
		$this->em->flush();
		return $tache;
	}

	/**
	 * Summary of abandonner
	 * @param int $tacheId
	 * @param Utilisateur|null $user
	 * @throws NotFoundHttpException
	 * @throws \DomainException
	 * @return object
	 */
	public function abandonner(int $tacheId, ?Utilisateur $user = null): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);
		if (!$tache) {
			throw new NotFoundHttpException('Tâche introuvable');
		}
		$this->verifierProprietaire($tache, $user);

		if ($tache->getStatut()->getCode() !== StatutTacheEnum::A_REFAIRE->value) {
			throw new \DomainException(
				'Seule une tâche "À refaire" peut être abandonnée.'
			);
		}

		$statutNonFait = $this->statutRepository->findOneBy([
			"code" => StatutTacheEnum::NON_FAIT->value,
		]);
		$tache->setStatut($statutNonFait);
		$this->em->flush();
		return $tache;
	}

	/**
	 * Summary of verifierProprietaire
	 * @param TachePlanifiee $tache
	 * @param mixed $user
	 * @throws \DomainException
	 * @return void
	 */
	private function verifierProprietaire(TachePlanifiee $tache, ?Utilisateur $user): void
	{
		if ($user === null) {
			return; // Appel interne (ex. tests) — pas de contexte utilisateur
		}

		foreach ($tache->getAssignations() as $assigne) {
			if ($assigne->getId() === $user->getId()) {
				return;
			}
		}

		throw new \DomainException('Cette tâche ne t\'est pas assignée.');
	}



	/** @return TachePlanifiee[] */
	public function getTachesEnRetard(): array
	{
		$aujourdhui = (new \DateTimeImmutable('today'))->format('Y-m-d');

		return $this->tacheRepository->createQueryBuilder('t')
			->join('t.statut', 's')
			->where('s.code = :statut')
			->andWhere('t.datePrevue < :aujourdhui')
			->setParameter('statut', StatutTacheEnum::A_FAIRE->value)
			->setParameter('aujourdhui', $aujourdhui)
			->orderBy('t.datePrevue', 'ASC')
			->getQuery()
			->getResult();
	}

	/**
	 * Summary of marquerNonFait
	 * @param int $tacheId
	 * @param mixed $penaliteEnum
	 * @throws NotFoundHttpException
	 * @throws \DomainException
	 * @return object
	 */
	public function marquerNonFait(int $tacheId, ?\App\Enum\PenaliteEnum $penaliteEnum = null): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);
		if (!$tache) {
			throw new NotFoundHttpException('Tâche introuvable');
		}

		if ($tache->getStatut()->getCode() !== StatutTacheEnum::A_FAIRE->value) {
			throw new \DomainException('Seule une tâche "À faire" peut être marquée non faite.');
		}

		$statutNonFait = $this->statutRepository->findOneBy(['code' => StatutTacheEnum::NON_FAIT->value]);
		$tache->setStatut($statutNonFait);

		// Montant du malus : pénalité explicite sinon montant du modèle
		$montantMalus = 0.0;
		if ($penaliteEnum !== null) {
			$montantMalus = abs($penaliteEnum->montant());
			$tache->setPenalite($penaliteEnum);
		} else {
			$montantMalus = abs((float) ($tache->getModeleTache()->getMontant() ?? '0.00'));
		}

		if ($montantMalus > 0) {
			foreach ($tache->getAssignations() as $enfant) {
				$this->financeService->debiter(
					$enfant,
					(string) $montantMalus,
					TypeJournalEnum::PENALITE,
					'Non fait : ' . $tache->getModeleTache()->getNom() . ' du ' . $tache->getDatePrevue()->format('d/m/Y')
				);
			}
		}

		$this->em->flush();
		return $tache;
	}
}
