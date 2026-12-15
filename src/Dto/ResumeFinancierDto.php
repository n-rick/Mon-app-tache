<?php
declare(strict_types=1);

namespace App\Dto;

final readonly class ResumeFinancierDto
{
    public function __construct(
        public string $mois,
        public string $montantBase,
        public string $totalMalus,
        public string $totalBonus,
        public string $soldeActuel,
        public bool $estCloture,
        public ?string $montantFinal = null,
    ) {}
}
