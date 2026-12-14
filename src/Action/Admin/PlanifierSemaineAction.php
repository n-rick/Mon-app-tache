<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Domain\PlanificationService;
use App\Dto\TacheSemaineDto;
use App\Form\TachePlanifieeType;
use App\Responder\HtmlResponder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class PlanifierSemaineAction extends AbstractController
{
	public function __construct(
		private readonly PlanificationService $planificationService,
		private readonly HtmlResponder $responder
	) {
	}

	#[
		Route(
			"/parent/planification",
			name: "app_parent_planification",
			methods: ["GET", "POST"]
		)
	]
	#[IsGranted("ROLE_PARENT")]
	public function __invoke(Request $request): Response
	{
		// Date de début de semaine (lundi)
		$debutParam = $request->query->get("debut");
		try {
			$debutSemaine = $debutParam
				? new \DateTimeImmutable($debutParam)
				: new \DateTimeImmutable("monday this week");
		} catch (\Exception) {
			$debutSemaine = new \DateTimeImmutable("monday this week");
		}
		$debutSemaine = $debutSemaine->modify("monday this week")->setTime(0, 0);

		$form = $this->createForm(TachePlanifieeType::class);
		$form->handleRequest($request);

		if ($form->isSubmitted() && $form->isValid()) {
			$data = $form->getData();
			$this->planificationService->planifier(
				$data["modeleTache"],
				$data["datePrevue"],
				$data["assignations"]
			);

			return $this->redirectToRoute("app_parent_planification", [
				"debut" => $debutSemaine->format("Y-m-d"),
			]);
		}

		$taches = $this->planificationService->getTachesSemaine($debutSemaine);
		$tachesParJour = [];
		foreach ($taches as $tache) {
			$dto = TacheSemaineDto::fromEntity($tache);
			$tachesParJour[$dto->dateKey][] = $dto;
		}

		return $this->responder->render("parent/planification/index.html.twig", [
			"form" => $form->createView(),
			"debutSemaine" => $debutSemaine,
			"tachesParJour" => $tachesParJour,
		]);
	}
}
