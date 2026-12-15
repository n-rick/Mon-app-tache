<?php
declare(strict_types=1);

namespace App\Domain;

use App\Entity\ModeleTache;
use App\Entity\TachePlanifiee;
use App\Entity\Utilisateur;
use App\Enum\StatutTacheEnum;
use App\Repository\StatutTacheRepository;
use App\Repository\TachePlanifieeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityManagerInterface;

final class PlanificationService
{
	public function __construct(
		private readonly TachePlanifieeRepository $tacheRepository,
		private readonly StatutTacheRepository $statutRepository,
		private readonly EntityManagerInterface $em
	) {
	}

	/** @param Utilisateur[] $enfants */
	public function planifier(
		ModeleTache $modele,
		\DateTimeInterface $date,
		array|ArrayCollection $enfants
	): TachePlanifiee {
		$tache = new TachePlanifiee();
		$tache->setModeleTache($modele);
		$tache->setDatePrevue($date);

		$statutAFaire = $this->statutRepository->findOneBy([
			"code" => StatutTacheEnum::A_FAIRE->value,
		]);
		$tache->setStatut($statutAFaire);

		$tache->setEstPartagee(count($enfants) > 1);
		foreach ($enfants as $enfant) {
			$tache->addAssignation($enfant);
		}

		$this->em->persist($tache);
		$this->em->flush();

		return $tache;
	}

	/** @return TachePlanifiee[] */
	public function getTachesSemaine(\DateTimeInterface $debutSemaine): array
	{
		$debut = $debutSemaine->format("Y-m-d");
		$fin = (clone $debutSemaine)->modify("+6 days")->format("Y-m-d");

		return $this->tacheRepository
			->createQueryBuilder("t")
			->where("t.datePrevue >= :debut")
			->andWhere("t.datePrevue <= :fin")
			->setParameter("debut", $debut)
			->setParameter("fin", $fin)
			->orderBy("t.datePrevue", "ASC")
			->getQuery()
			->getResult();
	}

	public function modifier(
		TachePlanifiee $tache,
		ModeleTache $modele,
		\DateTimeInterface $date,
		array $enfants
	): TachePlanifiee {
		$this->verifierModifiable($tache);

		$tache->setModeleTache($modele);
		$tache->setDatePrevue($date);
		$tache->setEstPartagee(count($enfants) > 1);

		// On vide les anciennes assignations et on remet les nouvelles
		foreach ($tache->getAssignations()->toArray() as $ancien) {
			$tache->removeAssignation($ancien);
		}
		foreach ($enfants as $enfant) {
			$tache->addAssignation($enfant);
		}

		$this->em->flush();
		return $tache;
	}

	public function supprimer(TachePlanifiee $tache): void
	{
		$this->verifierModifiable($tache);

		// Supprime les liens dans tache_assignation avant la tâche
		foreach ($tache->getAssignations()->toArray() as $enfant) {
			$tache->removeAssignation($enfant);
		}

		$this->em->remove($tache);
		$this->em->flush();
	}

	private function verifierModifiable(TachePlanifiee $tache): void
	{
		$code = $tache->getStatut()->getCode();
		$statutsVerrouilles = [
			StatutTacheEnum::VALIDE->value,
			StatutTacheEnum::A_REFAIRE->value,
			StatutTacheEnum::NON_FAIT->value,
		];

		if (in_array($code, $statutsVerrouilles, true)) {
			throw new \DomainException(
				"Cette tâche est déjà clôturée financièrement et ne peut plus être modifiée."
			);
		}
	}
}
