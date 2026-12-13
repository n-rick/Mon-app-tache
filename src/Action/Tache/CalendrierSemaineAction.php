<?php
declare(strict_types=1);

namespace App\Action\Tache;

use App\Domain\CalendrierService;
use App\Dto\CalendrierSemaineDto;
use App\Dto\TacheDto;
use App\Entity\TachePlanifiee;
use App\Entity\Utilisateur;
use App\Responder\HtmlResponder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class CalendrierSemaineAction extends AbstractController
{
	public function __construct(
		private readonly CalendrierService $calendrierService,
		private readonly HtmlResponder $responder
	) {
	}

	#[Route("/enfant/calendrier", name: "app_enfant_calendrier")]
	#[IsGranted("ROLE_ENFANT")]
	public function __invoke(): Response
	{
		/** @var Utilisateur $user */
		$user = $this->getUser();

		// 1. Appel au Domaine
		$taches = $this->calendrierService->getTachesDeLaSemaine($user);

		// 2. Transformation en DTO (séparation des responsabilités)
		$tachesParJour = [];
		foreach ($taches as $tache) {
			/** @var TachePlanifiee $tache */
			$date = $tache->getDatePrevue()->format("Y-m-d");
			$tachesParJour[$date][] = new TacheDto(
				id: $tache->getId(),
				icone: $tache->getModeleTache()->getIcone(),
				nom: $tache->getModeleTache()->getNom(),
				statutCode: $tache->getStatut()->getCode(),
				statutLibelle: $tache->getStatut()->getLibelle()
			);
		}

		$dto = new CalendrierSemaineDto(
			prenom: $user->getPrenom(),
			soldeActuel: $user->getSoldeActuel(),
			tachesParJour: $tachesParJour
		);

		// 3. Le Responder s'occupe du rendu
		return $this->responder->render("enfant/calendrier.html.twig", [
			"calendrier" => $dto,
			"debutSemaine" => new \DateTime("monday this week"),
		]);
	}
}
