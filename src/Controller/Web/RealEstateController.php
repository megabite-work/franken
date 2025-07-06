<?php

namespace App\Controller\Web;

use App\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/real-estates', format: 'html', name: 'real_estate_')]
final class RealEstateController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): Response
    {
        return $this->render('admin/real-estate/list.html.twig', [
            'types' => json_decode($this->forward('App\Controller\Admin\CategoryDealTypeController::list')->getContent(), true)['data'],
        ]);
    }
}
