<?php
declare(strict_types=1);

namespace App\Enum;

enum RoleEnum: string
{
	case PARENT = "ROLE_PARENT";
	case ENFANT = "ROLE_ENFANT";
}
