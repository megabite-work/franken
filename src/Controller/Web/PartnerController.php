<?php

namespace App\Controller\Web;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/partners", name: 'partner_')]
class PartnerController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): Response
    {
        return $this->render('admin/partner/list.html.twig');
    }

    #[Route('/{id}', name: 'view', methods: ['GET'])]
    public function view(int $id): Response
    {
        return $this->render('admin/partner/view.html.twig', [
            'id' => $id,
        ]);
    }
}
