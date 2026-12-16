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
	public function getTachesDuCycle(
		Utilisateur $user,
		\DateTimeInterface $debut,
		\DateTimeInterface $fin
	): array {
		return $this->repository
			->createQueryBuilder("t")
			->join("t.assignations", "u")
			->where("u.id = :userId")
			->andWhere("t.datePrevue >= :debut")
			->andWhere("t.datePrevue <= :fin")
			->setParameter("userId", $user->getId())
			->setParameter("debut", $debut->format("Y-m-d"))
			->setParameter("fin", $fin->format("Y-m-d"))
			->getQuery()
			->getResult();
	}
}
