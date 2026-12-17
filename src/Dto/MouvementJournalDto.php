<?php
declare(strict_types=1);

namespace App\Dto;

use App\Entity\Journal;

final readonly class MouvementJournalDto
{
    public function __construct(
        public string $date,
        public string $type,
        public string $description,
        public string $montant,
        public bool $estPositif,
    ) {}

    public static function fromEntity(Journal $journal): self
    {
        $montant = (float) $journal->getMontant();

        return new self(
            date: $journal->getDateOperation()->format('d/m/Y H:i'),
            type: $journal->getType()->value,
            description: $journal->getDescription(),
            montant: number_format($montant, 2, ',', ' ') . ' €',
            estPositif: $montant >= 0,
        );
    }
}
