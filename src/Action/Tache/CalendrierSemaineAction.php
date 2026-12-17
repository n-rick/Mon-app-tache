<?php
declare(strict_types=1);

namespace App\Action\Tache;

use App\Domain\CalendrierService;
use App\Domain\ConfigurationService;
use App\Domain\FinanceService;
use App\Dto\CalendrierSemaineDto;
use App\Dto\TacheDto;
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
		private readonly ConfigurationService $configurationService,
		private readonly FinanceService $financeService,
		private readonly HtmlResponder $responder
	) {
	}

	#[Route("/enfant/calendrier", name: "app_enfant_calendrier")]
	#[IsGranted("ROLE_ENFANT")]
	public function __invoke(): Response
	{
		/** @var Utilisateur $user */
		$user = $this->getUser();

		$ref = new \DateTimeImmutable("today");
		$debutCycle = $this->configurationService->getDebutCycle($ref);
		$finCycle = $this->configurationService->getFinCycle($ref);
		$joursCycle = $this->configurationService->getJoursCycle($ref);

		$taches = $this->calendrierService->getTachesDuCycle(
			$user,
			$debutCycle,
			$finCycle
		);

		$tachesParJour = [];
		foreach ($taches as $tache) {
			$date = $tache->getDatePrevue()->format("Y-m-d");
            $aujourdhui = (new \DateTimeImmutable('today'))->format('Y-m-d');
            $enRetard = $tache->getStatut()->getCode() === 'A_FAIRE'
                && $tache->getDatePrevue()->format('Y-m-d') < $aujourdhui;

            $tachesParJour[$date][] = new TacheDto(
                id: $tache->getId(),
                icone: $tache->getModeleTache()->getIcone(),
                nom: $tache->getModeleTache()->getNom(),
                statutCode: $tache->getStatut()->getCode(),
                statutLibelle: $tache->getStatut()->getLibelle(),
                enRetard: $enRetard
            );
		}

		$resume = $this->financeService->getResumePeriodeCourante(
			$user,
			$debutCycle
		);

		$dto = new CalendrierSemaineDto(
			prenom: $user->getPrenom(),
			resume: $resume,
			tachesParJour: $tachesParJour
		);

		return $this->responder->render("enfant/calendrier.html.twig", [
			"calendrier" => $dto,
			"joursCycle" => $joursCycle,
		]);
	}
}
