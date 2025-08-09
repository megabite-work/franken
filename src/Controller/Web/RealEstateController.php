<?php

namespace App\Controller\Web;

use App\Action\Attribute\GetAllAttributesForAdminAction;
use App\Controller\AbstractController;
use App\Dto\Attribute\AttributeQueryDto;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/real-estates', format: 'html', name: 'real_estate_')]
final class RealEstateController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(#[MapQueryString] AttributeQueryDto $dto, GetAllAttributesForAdminAction $action): Response
    {
        $list = $action($dto);

        return $this->render('admin/real-estate/list.html.twig', [
            'categories' => json_decode($this->forward('App\Controller\Admin\CategoryController::list')->getContent(), true)['data'],
            'deal_types' => json_decode($this->forward('App\Controller\Admin\CategoryDealTypeController::list')->getContent(), true)['data'],
            'attributes' => $list->data,
            'pagination' => $list->pagination
        ]);
    }
}
