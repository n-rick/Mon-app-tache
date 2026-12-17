<?php
declare(strict_types=1);

namespace App\Action\Tache;

use App\Domain\TacheService;
use App\Dto\TacheResponseDto;
use App\Entity\Utilisateur;
use App\Responder\JsonResponder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ReprendreTacheAction extends AbstractController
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
        /** @var Utilisateur $user */
        $user = $this->getUser();

        $tache = $this->tacheService->demarrer($id, $user);
        $dto = TacheResponseDto::fromEntity($tache);
        return $this->responder->render($dto);
    }
}
