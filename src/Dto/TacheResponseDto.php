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
		public string $statutLibelle
	) {
	}

	public static function fromEntity(TachePlanifiee $tache): self
	{
		return new self(
			id: $tache->getId(),
			nom: $tache->getModeleTache()->getNom(),
			icone: $tache->getModeleTache()->getIcone(),
			statutCode: $tache->getStatut()->getCode(),
			statutLibelle: $tache->getStatut()->getLibelle()
		);
	}
}
