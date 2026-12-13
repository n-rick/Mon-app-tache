<?php
declare(strict_types=1);

namespace App\Dto;

readonly final class CalendrierSemaineDto
{
	public function __construct(
		public string $prenom,
		public string $soldeActuel,
		public array $tachesParJour
	) {
		// Tableau indexé par date (Y-m-d)
	}
}
