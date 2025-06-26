<?php

namespace App\Controller\Web;

use App\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/research', format: 'html', name: 'research_')]
final class ResearchController extends AbstractController
{
    #[Route('/real-estate', name: 'real_estate', methods: ['GET'])]
    public function realEstate(): Response
    {
        return $this->render('admin/research/real-estate.html.twig');
    }
}
