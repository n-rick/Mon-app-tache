<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Domain\ConfigurationService;
use App\Domain\FinanceService;
use App\Entity\Periode;
use App\Enum\RoleEnum;
use App\Form\AppliquerPrimeType;
use App\Form\ConfigurationType;
use App\Form\MouvementFinancierType;
use App\Repository\PeriodeRepository;
use App\Repository\UtilisateurRepository;
use App\Responder\HtmlResponder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class FinancesAction extends AbstractController
{
	public function __construct(
		private readonly FinanceService $financeService,
		private readonly ConfigurationService $configurationService,
		private readonly UtilisateurRepository $userRepo,
		private readonly PeriodeRepository $periodeRepo,
		private readonly EntityManagerInterface $em,
		private readonly HtmlResponder $responder
	) {
	}

	#[
		Route(
			"/parent/finances",
			name: "app_parent_finances",
			methods: ["GET", "POST"]
		)
	]
	#[IsGranted("ROLE_PARENT")]
	public function __invoke(Request $request): Response
	{
		$config = $this->configurationService->getConfiguration();
		$duree = $config->getDureeCycleJours();

		// Date de référence pour choisir le cycle (par défaut : aujourd'hui)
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

		$enfants = $this->userRepo->findBy(["role" => RoleEnum::ENFANT->value]);

		$primeForm = $this->createForm(AppliquerPrimeType::class);
        $primeForm->handleRequest($request);

        if ($primeForm->isSubmitted() && $primeForm->isValid()) {
            $data = $primeForm->getData();
            $enfant = $data['enfant'];
            /** @var \App\Entity\Prime $prime */
            $prime = $data['prime'];

            $this->financeService->ajouterMouvementManuel(
                $enfant,
                'BONUS',
                $prime->getMontantDefaut(),
                $prime->getLibelle()
            );
            $this->addFlash('success', 'Prime appliquée.');
            return $this->redirectToRoute('app_parent_finances', ['ref' => $debutCycle->format('Y-m-d')]);
        }

		// 1. Formulaire de configuration
		$configForm = $this->createForm(ConfigurationType::class, $config);
		$configForm->handleRequest($request);

		if ($configForm->isSubmitted() && $configForm->isValid()) {
			$this->em->flush();
			$this->addFlash("success", "Configuration enregistrée.");
			return $this->redirectToRoute("app_parent_finances");
		}

		// 2. Actions cycle de vie du cycle
		if ($request->isMethod("POST")) {
			$action = $request->request->get("action");

			if (in_array($action, ["ouvrir", "cloturer", "rouvrir"], true)) {
				foreach ($enfants as $enfant) {
					$periode = $this->periodeRepo->findOneBy([
						"utilisateur" => $enfant,
						"dateDebut" => new \DateTime($debutCycle->format("Y-m-d")),
					]);

					try {
						if ($action === "ouvrir") {
							$this->financeService->ouvrirPeriode($enfant, $debutCycle);
						} elseif ($action === "cloturer" && $periode) {
							$this->financeService->cloturerPeriode($periode);
						} elseif ($action === "rouvrir" && $periode) {
							$this->financeService->rouvrirPeriode($periode);
						}
					} catch (\DomainException $e) {
						$this->addFlash("error", $e->getMessage());
					}
				}
				$this->addFlash("success", "Action '$action' effectuée sur le cycle.");
				return $this->redirectToRoute("app_parent_finances", [
					"ref" => $debutCycle->format("Y-m-d"),
				]);
			}
		}

		// 3. Formulaire Bonus / Malus manuel
		$mouvementForm = $this->createForm(MouvementFinancierType::class);
		$mouvementForm->handleRequest($request);

		if ($mouvementForm->isSubmitted() && $mouvementForm->isValid()) {
			$data = $mouvementForm->getData();
			$enfant = $data["enfant"];

			$periodeEnCours = $this->periodeRepo->findOneBy([
				"utilisateur" => $enfant,
				"dateDebut" => new \DateTime($debutCycle->format("Y-m-d")),
			]);

			if (!$periodeEnCours) {
				$this->addFlash(
					"error",
					"Ouvrez d'abord la période pour {$enfant->getPrenom()} avant d'ajouter un mouvement."
				);
			} elseif ($periodeEnCours->isEstCloture()) {
				$this->addFlash(
					"error",
					"La période en cours de {$enfant->getPrenom()} est clôturée."
				);
			} else {
				$this->financeService->ajouterMouvementManuel(
					$enfant,
					$data["type"],
					(string) $data["montant"],
					$data["motif"]
				);
				$this->addFlash("success", "Mouvement enregistré.");
			}

			return $this->redirectToRoute("app_parent_finances", [
				"ref" => $debutCycle->format("Y-m-d"),
			]);
		}

		// 4. Calcul des résumés par enfant
		$resumes = [];
		$nbClotures = 0;
		$nbOuverts = 0;

		foreach ($enfants as $enfant) {
			$periode = $this->periodeRepo->findOneBy([
				"utilisateur" => $enfant,
				"dateDebut" => new \DateTime($debutCycle->format("Y-m-d")),
			]);

			if ($periode) {
				$resume = $this->financeService->getResumePeriode($periode);
				if ($periode->isEstCloture()) {
					$nbClotures++;
				} else {
					$nbOuverts++;
				}
				$existe = true;
			} else {
				$resume = $this->financeService->getResumePeriodeCourante(
					$enfant,
					$debutCycle
				);
				$existe = false;
			}

			$resumes[] = [
				"enfant" => $enfant,
				"resume" => $resume,
				"existe" => $existe,
			];
		}

		$etatCycle = match (true) {
			$nbClotures === count($enfants) && count($enfants) > 0 => "cloture",
			$nbOuverts > 0 => "ouvert",
			default => "non_ouvert",
		};

		return $this->responder->render("parent/finances/index.html.twig", [
			"debutCycle" => $debutCycle,
			"finCycle" => $finCycle,
			"dureeCycle" => $duree,
			"resumes" => $resumes,
			"configForm" => $configForm->createView(),
			"form" => $mouvementForm->createView(),
			'primeForm' => $primeForm->createView(),
			"etatCycle" => $etatCycle,
		]);
	}
}
