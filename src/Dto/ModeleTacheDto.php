<?php
declare(strict_types=1);

namespace App\Dto;

use App\Entity\ModeleTache;

readonly final class ModeleTacheDto
{
	public function __construct(
		public int $id,
		public string $code,
		public string $nom,
		public string $icone,
		public ?int $dureeParDefaut,
		public ?string $montant
	) {
	}

	public static function fromEntity(ModeleTache $modele): self
	{
		return new self(
			id: $modele->getId(),
			code: $modele->getCode(),
			nom: $modele->getNom(),
			icone: $modele->getIcone(),
			dureeParDefaut: $modele->getDureeParDefaut(),
			montant: $modele->getMontant()
		);
	}
}
