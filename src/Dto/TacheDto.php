<?php
declare(strict_types=1);

namespace App\Dto;

readonly final class TacheDto
{
	public function __construct(
		public string $icone,
		public string $nom,
		public string $statutLibelle
	) {
	}
}
