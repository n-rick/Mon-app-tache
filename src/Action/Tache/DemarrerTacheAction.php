<?php
declare(strict_types=1);

namespace App\Action\Tache;

use App\Domain\TacheService;
use App\Dto\TacheResponseDto;
use App\Responder\JsonResponder;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class DemarrerTacheAction
{
	public function __construct(
		private readonly TacheService $tacheService,
		private readonly JsonResponder $responder
	) {
	}

	#[
		Route(
			"/api/taches/{id}/demarrer",
			name: "api_tache_demarrer",
			methods: ["PATCH"]
		)
	]
	#[IsGranted("ROLE_ENFANT")]
	public function __invoke(int $id): Response
	{
		// 1. Appel au Domaine
		$tache = $this->tacheService->demarrer($id);

		// 2. Transformation en DTO
		$dto = TacheResponseDto::fromEntity($tache);

		// 3. Réponse JSON
		return $this->responder->render($dto);
	}
}
