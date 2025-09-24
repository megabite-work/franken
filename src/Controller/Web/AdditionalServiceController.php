<?php

namespace App\Controller\Web;

use App\Action\Service\GetAllServiceEntitiesForAdminAction;
use App\Action\Service\GetServiceEntityByIdAction;
use App\Dto\Service\ServiceQueryDto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route(path: '/additional-services', name: 'additional_service_')]
class AdditionalServiceController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(#[MapQueryString] ServiceQueryDto $dto, GetAllServiceEntitiesForAdminAction $action): Response
    {
        $list = $action($dto);

        return $this->render('admin/additional-service/list.html.twig', [
            'services' => $list->data,
            'pagination' => $list->pagination
        ]);
    }

    #[Route('/create', name: 'create', methods: ['GET'])]
    public function create(): Response
    {
        return $this->render('admin/additional-service/create.html.twig');
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET'])]
    public function edit(int $id, GetServiceEntityByIdAction $action): Response
    {
        $service = $action($id);

        return $this->render('admin/additional-service/edit.html.twig', [
            'id' => $id,
            'service' => $service
        ]);
    }
}
