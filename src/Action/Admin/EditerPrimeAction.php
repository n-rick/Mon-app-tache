<?php
declare(strict_types=1);

namespace App\Action\Admin;

use App\Entity\Prime;
use App\Form\PrimeType;
use App\Responder\HtmlResponder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class EditerPrimeAction extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly HtmlResponder $responder,
    ) {}

    #[Route('/parent/primes/{id}', name: 'app_parent_prime_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[Route('/parent/primes/nouvelle', name: 'app_parent_prime_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_PARENT')]
    public function __invoke(?Prime $prime, Request $request): Response
    {
        $isNew = $prime === null;
        $prime ??= new Prime();

        $form = $this->createForm(PrimeType::class, $prime);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($isNew) {
                $this->em->persist($prime);
            }
            $this->em->flush();
            return $this->redirectToRoute('app_parent_primes_index');
        }

        return $this->responder->render('parent/primes/edit.html.twig', [
            'form' => $form->createView(),
            'prime' => $prime,
            'isNew' => $isNew,
        ]);
    }
}
