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

final class CreerModeleTacheAction extends AbstractController
{
	public function __construct(
		private readonly EntityManagerInterface $em,
		private readonly HtmlResponder $responder
	) {
	}

	#[
		Route(
			"/parent/taches/nouvelle",
			name: "app_parent_tache_new",
			methods: ["GET", "POST"]
		)
	]
	#[IsGranted("ROLE_PARENT")]
	public function __invoke(Request $request): Response
	{
		$modele = new ModeleTache();
		$form = $this->createForm(ModeleTacheType::class, $modele);
		$form->handleRequest($request);

		if ($form->isSubmitted() && $form->isValid()) {
			$this->em->persist($modele);
			$this->em->flush();

			return $this->redirectToRoute("app_parent_taches_index");
		}

		return $this->responder->render("parent/taches/edit.html.twig", [
			"form" => $form->createView(),
			"modele" => $modele,
		]);
	}
}
