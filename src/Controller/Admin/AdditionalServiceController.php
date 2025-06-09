<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;

#[Route(path: "/additional-services", name: 'additional_services_')]
#[OA\Tag(name: 'Admin Additional Service')]
class AdditionalServiceController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): Response
    {
        return $this->render('admin/additional-service/list.html.twig');
    }

    #[Route('/create', name: 'create', methods: ['GET'])]
    public function create(): Response
    {
        return $this->render('admin/additional-service/create.html.twig');
    }

    #[Route('/{id}', name: 'edit', methods: ['GET'])]
    public function edit(int $id): Response
    {
        return $this->render('admin/additional-service/edit.html.twig', [
            'id' => $id,
        ]);
    }
}
