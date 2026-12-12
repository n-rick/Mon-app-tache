<?php
declare(strict_types=1);

namespace App\Enum;

enum TypeJournalEnum: string
{
	case TACHE_VALIDEE = "TACHE_VALIDEE";
	case PENALITE = "PENALITE";
	case PRIME = "PRIME";
	case VERSEMENT_MENSUEL = "VERSEMENT_MENSUEL";
}
