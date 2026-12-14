<?php
declare(strict_types=1);

namespace App\Domain;

use App\Entity\Journal;
use App\Entity\Utilisateur;
use App\Enum\TypeJournalEnum;
use Doctrine\ORM\EntityManagerInterface;

final class FinanceService
{
	public function __construct(private readonly EntityManagerInterface $em)
	{
	}

	public function crediter(
		Utilisateur $user,
		string $montant,
		TypeJournalEnum $type,
		string $description
	): void {
		// 1. Mise à jour du solde (on cast en float pour l'addition, puis on reformate en string)
		$nouveauSolde = (float) $user->getSoldeActuel() + (float) $montant;
		$user->setSoldeActuel(number_format($nouveauSolde, 2, ".", ""));

		// 2. Création de la ligne dans le journal
		$journal = new Journal();
		$journal->setUtilisateur($user);
		$journal->setDateOperation(new \DateTime());
		$journal->setMontant($montant);
		$journal->setType($type);
		$journal->setDescription($description);

		$this->em->persist($journal);
		// Le flush sera fait par le service appelant pour garder la transaction globale
	}

	public function debiter(
		Utilisateur $user,
		string $montantDemande,
		TypeJournalEnum $type,
		string $description
	): void {
		$soldeActuel = (float) $user->getSoldeActuel();
		$montantDemande = abs((float) $montantDemande); // <-- abs() ici

		// Règle métier : on ne peut pas descendre en dessous de 0
		$montantEffectif = min($soldeActuel, $montantDemande);

		if ($montantEffectif <= 0) {
			return;
		}

		$nouveauSolde = $soldeActuel - $montantEffectif;
		$user->setSoldeActuel(number_format($nouveauSolde, 2, ".", ""));

		$journal = new Journal();
		$journal->setUtilisateur($user);
		$journal->setDateOperation(new \DateTime());
		$journal->setMontant(number_format(-$montantEffectif, 2, ".", ""));
		$journal->setType($type);
		$journal->setDescription($description);

		$this->em->persist($journal);
	}
}
