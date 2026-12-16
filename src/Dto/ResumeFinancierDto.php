<?php
declare(strict_types=1);

namespace App\Dto;

readonly final class ResumeFinancierDto
{
	public function __construct(
		public string $dateDebut,
		public string $dateFin,
		public ?string $libelle,
		public string $montantBase,
		public string $totalMalus,
		public string $totalBonus,
		public string $soldeActuel,
		public bool $estCloture,
		public ?string $montantFinal = null
	) {
	}
}
