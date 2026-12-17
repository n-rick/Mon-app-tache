<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Entity\Prime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class SupprimerPrimeAction extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    #[Route('/parent/primes/{id}/supprimer', name: 'app_parent_prime_delete', methods: ['POST'])]
    #[IsGranted('ROLE_PARENT')]
    public function __invoke(Prime $prime, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('delete_prime_' . $prime->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $this->em->remove($prime);
        $this->em->flush();

        $this->addFlash('success', 'Prime supprimée.');
        return $this->redirectToRoute('app_parent_primes_index');
    }
}
