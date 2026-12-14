<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Entity\ModeleTache;
use App\Form\ModeleTacheType;
use App\Responder\HtmlResponder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ModifierModeleTacheAction extends AbstractController
{
	public function __construct(
		private readonly EntityManagerInterface $em,
		private readonly HtmlResponder $responder
	) {
	}

	#[
		Route(
			"/parent/taches/{id}/modifier",
			name: "app_parent_tache_edit",
			methods: ["GET", "POST"]
		)
	]
	#[IsGranted("ROLE_PARENT")]
	public function __invoke(ModeleTache $modele, Request $request): Response
	{
		$form = $this->createForm(ModeleTacheType::class, $modele);
		$form->handleRequest($request);

		if ($form->isSubmitted() && $form->isValid()) {
			$this->em->flush();

			return $this->redirectToRoute("app_parent_taches_index");
		}

		return $this->responder->render("parent/taches/edit.html.twig", [
			"form" => $form->createView(),
			"modele" => $modele,
		]);
	}
}
