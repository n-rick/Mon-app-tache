<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Domain\PlanificationService;
use App\Entity\TachePlanifiee;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class SupprimerTacheAction extends AbstractController
{
	public function __construct(private readonly PlanificationService $service)
	{
	}

	#[
		Route(
			"/parent/planification/{id}/supprimer",
			name: "app_parent_tache_delete",
			methods: ["POST"]
		)
	]
	#[IsGranted("ROLE_PARENT")]
	public function __invoke(TachePlanifiee $tache, Request $request): Response
	{
		if (
			!$this->isCsrfTokenValid(
				"delete_tache_" . $tache->getId(),
				$request->request->get("_token")
			)
		) {
			throw $this->createAccessDeniedException("Jeton CSRF invalide.");
		}

		try {
			$this->service->supprimer($tache);
			$this->addFlash("success", "Tâche supprimée.");
		} catch (\DomainException $e) {
			$this->addFlash("error", $e->getMessage());
		}

		return $this->redirectToRoute("app_parent_planification", [
			"debut" => $tache
				->getDatePrevue()
				->modify("monday this week")
				->format("Y-m-d"),
		]);
	}
}
