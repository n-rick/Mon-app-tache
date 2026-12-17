<?php
declare(strict_types=1);

namespace App\Action\Tache;

use App\Domain\ConfigurationService;
use App\Domain\FinanceService;
use App\Entity\Utilisateur;
use App\Repository\PeriodeRepository;
use App\Responder\HtmlResponder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class HistoriqueEnfantAction extends AbstractController
{
    public function __construct(
        private readonly FinanceService $financeService,
        private readonly ConfigurationService $configurationService,
        private readonly PeriodeRepository $periodeRepository,
        private readonly HtmlResponder $responder,
    ) {}

    #[Route('/enfant/historique', name: 'app_enfant_historique')]
    #[IsGranted('ROLE_ENFANT')]
    public function __invoke(): Response
    {
        /** @var Utilisateur $user */
        $user = $this->getUser();

        $ref = new \DateTimeImmutable('today');
        $debutCycle = $this->configurationService->getDebutCycle($ref);
        $finCycle = $this->configurationService->getFinCycle($ref);

        $periode = $this->periodeRepository->findOneBy([
            'utilisateur' => $user,
            'dateDebut' => new \DateTime($debutCycle->format('Y-m-d')),
        ]);

        $mouvements = $periode ? $this->financeService->getMouvementsPeriode($periode) : [];
        $resume = $periode
            ? $this->financeService->getResumePeriode($periode)
            : $this->financeService->getResumePeriodeCourante($user, $debutCycle);

        return $this->responder->render('enfant/historique.html.twig', [
            'mouvements' => $mouvements,
            'resume' => $resume,
            'debutCycle' => $debutCycle,
            'finCycle' => $finCycle,
        ]);
    }
}
