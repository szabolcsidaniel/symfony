<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Review;
use App\Form\ReviewType;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ReviewController extends AbstractController
{
    #[Route('/', name: 'review_index')]
    public function index(Request $request, ReviewRepository $repository): Response
    {
        $search = $request->query->getString('q');
        $reviews = $search
            ? $repository->findByCompanyName($search)
            : $repository->findAllOrderedByDate();

        return $this->render('review/index.html.twig', [
            'reviews' => $reviews,
            'search' => $search,
        ]);
    }

    #[Route('/review/new', name: 'review_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $review = new Review();
        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($review);
            $em->flush();

            $this->addFlash('success', 'Köszönjük a véleményed!');

            return $this->redirectToRoute('review_index');
        }

        return $this->render('review/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/api/companies', name: 'api_companies', methods: ['GET'])]
    public function autocomplete(Request $request, ReviewRepository $repository): JsonResponse
    {
        $query = trim($request->query->getString('q'));

        if ($query === '') {
            return $this->json([]);
        }

        return $this->json($repository->findDistinctCompanyNames($query));
    }

    #[Route('/review/{id}', name: 'review_show', requirements: ['id' => '\d+'])]
    public function show(Review $review): Response
    {
        return $this->render('review/show.html.twig', [
            'review' => $review,
        ]);
    }
}
