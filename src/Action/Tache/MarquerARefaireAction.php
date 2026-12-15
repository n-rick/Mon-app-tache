<?php
declare(strict_types=1);

namespace App\Action\Tache;

use App\Domain\TacheService;
use App\Dto\TacheResponseDto;
use App\Enum\PenaliteEnum;
use App\Responder\JsonResponder;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class MarquerARefaireAction
{
	public function __construct(
		private readonly TacheService $tacheService,
		private readonly JsonResponder $responder
	) {
	}

	#[
		Route(
			"/api/taches/{id}/a-refaire",
			name: "api_tache_a_refaire",
			methods: ["PATCH"]
		)
	]
	#[IsGranted("ROLE_PARENT")]
	public function __invoke(int $id, Request $request): Response
	{
		// On récupère la pénalité depuis le JSON envoyé par le JS
        $data = json_decode($request->getContent(), true);
        $penaliteCode = $data['penalite'] ?? null;

        // Si "DEFAUT" ou vide, on passe null au service pour utiliser le montant de la tâche
        $penaliteEnum = null;
        if ($penaliteCode && $penaliteCode !== 'DEFAUT') {
            $penaliteEnum = PenaliteEnum::tryFrom($penaliteCode);
        }

        $tache = $this->tacheService->marquerARefaire($id, $penaliteEnum);
		$dto = TacheResponseDto::fromEntity($tache);

		return $this->responder->render($dto);
	}
}
