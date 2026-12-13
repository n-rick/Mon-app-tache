<?php
declare(strict_types=1);

namespace App\Domain;

use App\Entity\Utilisateur;
use App\Repository\TachePlanifieeRepository;

final class CalendrierService
{
	public function __construct(
		private readonly TachePlanifieeRepository $repository
	) {
	}

	/** @return \App\Entity\TachePlanifiee[] */
	public function getTachesDeLaSemaine(Utilisateur $user): array
	{
		// On fixe le début au lundi à 00:00:00
		$debutSemaine = (new \DateTime("monday this week"))->format("Y-m-d");

		// On fixe la fin au dimanche à 23:59:59 pour être sûr d'inclure toutes les tâches du dimanche
		$finSemaine = (new \DateTime("sunday this week"))->format("Y-m-d");

		return $this->repository
			->createQueryBuilder("t")
			->join("t.assignations", "u")
			->where("u.id = :userId")
			->andWhere("t.datePrevue >= :debut")
			->andWhere("t.datePrevue <= :fin")
			->setParameter("userId", $user->getId())
			->setParameter("debut", $debutSemaine)
			->setParameter("fin", $finSemaine)
			->getQuery()
			->getResult();
	}
}
