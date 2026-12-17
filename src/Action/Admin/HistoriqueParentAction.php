<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Domain\FinanceService;
use App\Enum\RoleEnum;
use App\Repository\PeriodeRepository;
use App\Repository\UtilisateurRepository;
use App\Responder\HtmlResponder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class HistoriqueParentAction extends AbstractController
{
    public function __construct(
        private readonly FinanceService $financeService,
        private readonly PeriodeRepository $periodeRepository,
        private readonly UtilisateurRepository $userRepo,
        private readonly HtmlResponder $responder,
    ) {}

    #[Route('/parent/historique', name: 'app_parent_historique')]
    #[IsGranted('ROLE_PARENT')]
    public function __invoke(Request $request): Response
    {
        $enfants = $this->userRepo->findBy(['role' => RoleEnum::ENFANT->value], ['prenom' => 'ASC']);

        $enfantId = $request->query->get('enfant');
        $enfantSelectionne = $enfantId
            ? $this->userRepo->find((int) $enfantId)
            : null;

        $mouvements = [];
        if ($enfantSelectionne) {
            // On prend toutes les périodes de l'enfant, de la plus récente à la plus ancienne
            $periodes = $this->periodeRepository->findBy(
                ['utilisateur' => $enfantSelectionne],
                ['dateDebut' => 'DESC']
            );
            foreach ($periodes as $periode) {
                $mouvements[] = [
                    'periode' => $periode,
                    'lignes' => $this->financeService->getMouvementsPeriode($periode),
                ];
            }
        }

        return $this->responder->render('parent/historique/index.html.twig', [
            'enfants' => $enfants,
            'enfantSelectionne' => $enfantSelectionne,
            'groupes' => $mouvements,
        ]);
    }
}