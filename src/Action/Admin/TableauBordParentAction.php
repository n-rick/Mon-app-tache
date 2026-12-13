<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Domain\TacheService;
use App\Dto\TacheResponseDto;
use App\Responder\HtmlResponder;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class TableauBordParentAction
{
	public function __construct(
		private readonly TacheService $tacheService,
		private readonly HtmlResponder $responder
	) {
	}

	#[Route("/parent/dashboard", name: "app_parent_dashboard")]
	#[IsGranted("ROLE_PARENT")]
	public function __invoke(): Response
	{
		// 1. On récupère les tâches à valider via le Domaine
		$tachesEntites = $this->tacheService->getTachesAValider();

		// 2. On les transforme en DTOs (pour la vue)
		$tachesDto = array_map(
			fn($tache) => TacheResponseDto::fromEntity($tache),
			$tachesEntites
		);

		// 3. On affiche la vue
		return $this->responder->render("parent/dashboard.html.twig", [
			"taches" => $tachesDto,
		]);
	}
}
