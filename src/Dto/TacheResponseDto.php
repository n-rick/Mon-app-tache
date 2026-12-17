<?php

declare(strict_types=1);

namespace App\Dto;

use App\Entity\TachePlanifiee;

readonly final class TacheResponseDto
{
	public function __construct(
		public int $id,
		public string $nom,
		public string $icone,
		public string $statutCode,
		public string $statutLibelle,
		public array $assigneA, // <-- Liste des prénoms
		public string $datePrevue,
	) {}


	public static function fromEntity(TachePlanifiee $tache): self
	{
		return new self(
			id: $tache->getId(),
			nom: $tache->getModeleTache()->getNom(),
			icone: $tache->getModeleTache()->getIcone(),
			statutCode: $tache->getStatut()->getCode(),
			statutLibelle: $tache->getStatut()->getLibelle(),
			// On récupère les prénoms des utilisateurs assignés
			assigneA: array_map(
				fn($user) => $user->getPrenom(),
				$tache->getAssignations()->toArray()
			),
			datePrevue: $tache->getDatePrevue()->format('d/m/Y'),
		);
	}
}
