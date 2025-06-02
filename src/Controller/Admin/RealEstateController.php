<?php

namespace App\Controller\Admin;

use App\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;

#[Route('/real-estates', format: 'json', name: 'real_estate_')]
#[OA\Tag(name: 'Admin Real Estate')]
final class RealEstateController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'], format: 'html')]
    public function list(): Response
    {
        return $this->render('admin/real-estate/list.html.twig');
    }
}
