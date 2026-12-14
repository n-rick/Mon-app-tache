<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Domain\PlanificationService;
use App\Entity\TachePlanifiee;
use App\Form\TachePlanifieeType;
use App\Responder\HtmlResponder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ModifierTacheAction extends AbstractController
{
	public function __construct(
		private readonly PlanificationService $service,
		private readonly HtmlResponder $responder
	) {
	}

	#[
		Route(
			"/parent/planification/{id}/modifier",
			name: "app_parent_tache_edit_planifiee",
			methods: ["GET", "POST"]
		)
	]
	#[IsGranted("ROLE_PARENT")]
	public function __invoke(TachePlanifiee $tache, Request $request): Response
	{
		$statutsVerrouilles = ["VALIDE", "A_REFAIRE", "NON_FAIT"];
		if (in_array($tache->getStatut()->getCode(), $statutsVerrouilles, true)) {
			$this->addFlash(
				"error",
				"Cette tâche est déjà clôturée financièrement et ne peut plus être modifiée."
			);
			return $this->redirectToRoute("app_parent_planification", [
				"debut" => $tache
					->getDatePrevue()
					->modify("monday this week")
					->format("Y-m-d"),
			]);
		}
		// Pré-remplissage du formulaire avec les valeurs actuelles
		$form = $this->createForm(TachePlanifieeType::class, [
			"modeleTache" => $tache->getModeleTache(),
			"datePrevue" => $tache->getDatePrevue(),
			"assignations" => $tache->getAssignations()->toArray(),
		]);
		$form->handleRequest($request);

		if ($form->isSubmitted() && $form->isValid()) {
			$data = $form->getData();
			try {
				$assignations = is_array($data["assignations"])
					? $data["assignations"]
					: $data["assignations"]->toArray();

				$this->service->modifier(
					$tache,
					$data["modeleTache"],
					$data["datePrevue"],
					$assignations
				);
				$this->addFlash("success", "Tâche modifiée.");
				return $this->redirectToRoute("app_parent_planification", [
					"debut" => $data["datePrevue"]
						->modify("monday this week")
						->format("Y-m-d"),
				]);
			} catch (\DomainException $e) {
				$this->addFlash("error", $e->getMessage());
			}
		}

		return $this->responder->render("parent/planification/edit.html.twig", [
			"form" => $form->createView(),
			"tache" => $tache,
		]);
	}
}
