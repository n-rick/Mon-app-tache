<?php
declare(strict_types=1);

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Enum\RoleEnum;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function index(): Response
    {
        /** @var Utilisateur $user */
        $user = $this->getUser();

        // Si c'est un enfant, on le redirige vers son calendrier
        if ($user->getRole() === RoleEnum::ENFANT) {
            return $this->redirectToRoute('app_enfant_calendrier');
        }

        // Pour les parents (pour l'instant)
        return new Response(
            '<h1>Bienvenue ' . $user->getPrenom() . ' !</h1>' .
            '<p>Ton rôle est : ' . $user->getRole()->value . '</p>' .
            '<a href="/logout">Se déconnecter</a>'
        );
    }
}