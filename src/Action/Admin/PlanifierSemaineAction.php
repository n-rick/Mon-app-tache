<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Domain\ConfigurationService;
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
		private readonly ConfigurationService $configurationService,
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
		$refParam = $request->query->get("ref");
		try {
			$ref = $refParam
				? new \DateTimeImmutable($refParam)
				: new \DateTimeImmutable("today");
		} catch (\Exception) {
			$ref = new \DateTimeImmutable("today");
		}

		$debutCycle = $this->configurationService->getDebutCycle($ref);
		$finCycle = $this->configurationService->getFinCycle($ref);
		$joursCycle = $this->configurationService->getJoursCycle($ref);
		$dureeCycle = count($joursCycle);

		$form = $this->createForm(TachePlanifieeType::class);
		$form->handleRequest($request);

		if ($form->isSubmitted() && $form->isValid()) {
			$data = $form->getData();
			$assignations = is_array($data["assignations"])
				? $data["assignations"]
				: $data["assignations"]->toArray();

			$this->planificationService->planifier(
				$data["modeleTache"],
				$data["datePrevue"],
				$assignations
			);

			return $this->redirectToRoute("app_parent_planification", [
				"ref" => $data["datePrevue"]->format("Y-m-d"),
			]);
		}

		$taches = $this->planificationService->getTachesPeriode(
			$debutCycle,
			$finCycle
		);
		$tachesParJour = [];
		foreach ($taches as $tache) {
			$dto = TacheSemaineDto::fromEntity($tache);
			$tachesParJour[$dto->dateKey][] = $dto;
		}

		return $this->responder->render("parent/planification/index.html.twig", [
			"form" => $form->createView(),
			"debutCycle" => $debutCycle,
			"finCycle" => $finCycle,
			"joursCycle" => $joursCycle,
			"dureeCycle" => $dureeCycle,
			"tachesParJour" => $tachesParJour,
		]);
	}
}
