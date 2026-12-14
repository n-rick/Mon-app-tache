<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Dto\ModeleTacheDto;
use App\Repository\ModeleTacheRepository;
use App\Responder\HtmlResponder;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ListeModeleTacheAction
{
	public function __construct(
		private readonly ModeleTacheRepository $repository,
		private readonly HtmlResponder $responder
	) {
	}

	#[Route("/parent/taches", name: "app_parent_taches_index", methods: ["GET"])]
	#[IsGranted("ROLE_PARENT")]
	public function __invoke(): Response
	{
		$entites = $this->repository->findBy([], ["code" => "ASC"]);

		$dtos = array_map(
			fn($modele) => ModeleTacheDto::fromEntity($modele),
			$entites
		);

		return $this->responder->render("parent/taches/index.html.twig", [
			"modeles" => $dtos,
		]);
	}
}
