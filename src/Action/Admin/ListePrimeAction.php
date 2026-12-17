<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Repository\PrimeRepository;
use App\Responder\HtmlResponder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ListePrimeAction extends AbstractController
{
    public function __construct(
        private readonly PrimeRepository $repository,
        private readonly HtmlResponder $responder,
    ) {}

    #[Route('/parent/primes', name: 'app_parent_primes_index', methods: ['GET'])]
    #[IsGranted('ROLE_PARENT')]
    public function __invoke(): Response
    {
        return $this->responder->render('parent/primes/index.html.twig', [
            'primes' => $this->repository->findBy([], ['libelle' => 'ASC']),
        ]);
    }
}
