<?php
declare(strict_types=1);

namespace App\Action\Tache;

use App\Domain\TacheService;
use App\Dto\TacheResponseDto;
use App\Responder\JsonResponder;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ReprendreTacheAction
{
	public function __construct(
		private readonly TacheService $tacheService,
		private readonly JsonResponder $responder
	) {
	}

	#[
		Route(
			"/api/taches/{id}/reprendre",
			name: "api_tache_reprendre",
			methods: ["PATCH"]
		)
	]
	#[IsGranted("ROLE_ENFANT")]
	public function __invoke(int $id): Response
	{
		$tache = $this->tacheService->reprendre($id);
		$dto = TacheResponseDto::fromEntity($tache);
		return $this->responder->render($dto);
	}
}
