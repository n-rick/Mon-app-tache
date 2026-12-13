<?php
declare(strict_types=1);

namespace App\Domain;

use App\Entity\TachePlanifiee;
use App\Enum\StatutTacheEnum;
use App\Repository\StatutTacheRepository;
use App\Repository\TachePlanifieeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class TacheService
{
	public function __construct(
		private readonly TachePlanifieeRepository $tacheRepository,
		private readonly StatutTacheRepository $statutRepository,
		private readonly EntityManagerInterface $em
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
}
