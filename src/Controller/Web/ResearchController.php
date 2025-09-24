<?php

namespace App\Controller\Web;

use App\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/research', name: 'research_')]
final class ResearchController extends AbstractController
{
    #[Route('/real-estate/search', name: 'real_estate_search', methods: ['GET'])]
    public function realEstateSearchForm(): Response
    {
        return $this->render('admin/research/real-estate/search.html.twig');
    }

    #[Route('/real-estate/results', name: 'real_estate_results', methods: ['GET'])]
    public function realEstateResults(): Response
    {
        return $this->render('admin/research/real-estate/results.html.twig');
    }
}
