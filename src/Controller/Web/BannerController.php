<?php

namespace App\Controller\Web;

use App\Action\Banner\GetAllBannerAction;
use App\Action\Banner\GetBannerByIdAction;
use App\Dto\Banner\BannerQueryDto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route(path: '/banners', name: 'banner_')]
class BannerController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(#[MapQueryString] BannerQueryDto $dto, GetAllBannerAction $action): Response
    {
        $list = $action($dto);
        
        return $this->render('admin/banner/list.html.twig', [
            'banners' => $list->data,
            'pagination' => $list->pagination
        ]);
    }

    #[Route('/create', name: 'create', methods: ['GET'])]
    public function create(): Response
    {
        return $this->render('admin/banner/create.html.twig');
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET'])]
    public function edit(int $id, GetBannerByIdAction $action): Response
    {
              
        return $this->render('admin/banner/edit.html.twig', [
            'id' => $id,
            'banner' => $action($id),
        ]);
    }
}
