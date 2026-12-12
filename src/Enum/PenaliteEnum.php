<?php
declare(strict_types=1);

namespace App\Enum;

enum PenaliteEnum: string
{
	case AUCUNE = "AUCUNE";
	case FAIBLE = "FAIBLE"; // ex: -0.50€
	case MOYENNE = "MOYENNE"; // ex: -1.00€
	case FORTE = "FORTE"; // ex: -2.00€

	public function montant(): float
	{
		return match ($this) {
			self::AUCUNE => 0.0,
			self::FAIBLE => -0.5,
			self::MOYENNE => -1.0,
			self::FORTE => -2.0,
		};
	}

	public function libelle(): string
	{
		return match ($this) {
			self::AUCUNE => "Aucune",
			self::FAIBLE => "Faible (-0.50 €)",
			self::MOYENNE => "Moyenne (-1.00 €)",
			self::FORTE => "Forte (-2.00 €)",
		};
	}
}
