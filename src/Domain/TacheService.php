<?php
declare(strict_types=1);

namespace App\Domain;

use App\Entity\TachePlanifiee;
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
	) {
	}

	public function demarrer(int $tacheId): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);

		if (!$tache) {
			throw new NotFoundHttpException("Tâche introuvable");
		}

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

	public function terminer(int $tacheId): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);

		if (!$tache) {
			throw new NotFoundHttpException("Tâche introuvable");
		}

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

	/** @return \App\Entity\TachePlanifiee[] */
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

	public function valider(int $tacheId): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);

		if (!$tache) {
			throw new NotFoundHttpException("Tâche introuvable");
		}

		// Règle métier : on ne valide qu'une tâche en attente
		if ($tache->getStatut()->getCode() !== StatutTacheEnum::A_VALIDER->value) {
			throw new \DomainException(
				'Cette tâche n\'est pas en attente de validation.'
			);
		}

		$statutValide = $this->statutRepository->findOneBy([
			"code" => StatutTacheEnum::VALIDE->value,
		]);
		$tache->setStatut($statutValide);

		// On boucle sur les enfants assignés (utile si tâche partagée)
		foreach ($tache->getAssignations() as $enfant) {
			$this->financeService->crediter(
				$enfant,
				$tache->getModeleTache()->getMontant(),
				TypeJournalEnum::TACHE_VALIDEE,
				$tache->getModeleTache()->getNom() .
					" du " .
					$tache->getDatePrevue()->format("d/m/Y")
			);
		}

		$this->em->flush();
		return $tache;
	}

	public function marquerARefaire(
		int $tacheId,
		\App\Enum\PenaliteEnum $penaliteEnum
	): TachePlanifiee {
		$tache = $this->tacheRepository->find($tacheId);

		if (!$tache) {
			throw new NotFoundHttpException("Tâche introuvable");
		}

		if ($tache->getStatut()->getCode() !== StatutTacheEnum::A_VALIDER->value) {
			throw new \DomainException(
				"Cette tâche ne peut pas être marquée à refaire."
			);
		}

		$statutARefaire = $this->statutRepository->findOneBy([
			"code" => StatutTacheEnum::A_REFAIRE->value,
		]);
		$tache->setStatut($statutARefaire);
		$tache->setPenalite($penaliteEnum);

		// Application de la pénalité financière pour chaque enfant assigné
		if ($penaliteEnum->montant() !== 0.0) {
			foreach ($tache->getAssignations() as $enfant) {
				$this->financeService->debiter(
					$enfant,
					(string) $penaliteEnum->montant(),
					TypeJournalEnum::PENALITE,
					"Pénalité : " .
						$tache->getModeleTache()->getNom() .
						" du " .
						$tache->getDatePrevue()->format("d/m/Y")
				);
			}
		}

		$this->em->flush();
		return $tache;
	}

	public function reprendre(int $tacheId): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);
		if (!$tache) {
			throw new NotFoundHttpException("Tâche introuvable");
		}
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

	public function abandonner(int $tacheId): TachePlanifiee
	{
		$tache = $this->tacheRepository->find($tacheId);
		if (!$tache) {
			throw new NotFoundHttpException("Tâche introuvable");
		}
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
}
