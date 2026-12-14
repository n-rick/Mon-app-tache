<?php
declare(strict_types=1);

namespace App\Dto;

use App\Entity\TachePlanifiee;

readonly final class TacheSemaineDto
{
	public function __construct(
		public int $id,
		public string $dateKey,
		public string $nom,
		public string $icone,
		public string $statutLibelle,
		public array $assigneA,
		public string $statutCode
	) {
	}

	public static function fromEntity(TachePlanifiee $tache): self
	{
		return new self(
			id: $tache->getId(),
			dateKey: $tache->getDatePrevue()->format("Y-m-d"),
			nom: $tache->getModeleTache()->getNom(),
			icone: $tache->getModeleTache()->getIcone(),
			statutLibelle: $tache->getStatut()->getLibelle(),
			assigneA: array_map(
				fn($u) => $u->getPrenom(),
				$tache->getAssignations()->toArray()
			),
			statutCode: $tache->getStatut()->getCode()
		);
	}
}
