<?php
declare(strict_types=1);

namespace App\Enum;

enum StatutTacheEnum: string
{
	case A_FAIRE = "A_FAIRE";
	case EN_COURS = "EN_COURS";
	case A_VALIDER = "A_VALIDER";
	case VALIDE = "VALIDE";
	case A_REFAIRE = "A_REFAIRE";
	case NON_FAIT = "NON_FAIT";

	public function libelle(): string
	{
		return match ($this) {
			self::A_FAIRE => "À faire",
			self::EN_COURS => "En cours",
			self::A_VALIDER => "En attente de validation",
			self::VALIDE => "Validé",
			self::A_REFAIRE => "À refaire",
			self::NON_FAIT => "Non fait",
		};
	}
}
