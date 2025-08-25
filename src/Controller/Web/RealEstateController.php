<?php

namespace App\Controller\Web;

use App\Action\AttributeCategoryDealType\GetAllAttributeCategoryDealTypesForAdminAction;
use App\Action\Category\GetAllCategoriesForParametersAction;
use App\Controller\AbstractController;
use App\Dto\AttributeCategoryDealType\AttributeCategoryDealTypeQueryDto;
use App\Enum\AnnouncementType;
use App\Enum\DealType;
use App\Enum\InputType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/real-estates', format: 'html', name: 'real_estate_')]
final class RealEstateController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(
        #[MapQueryString] AttributeCategoryDealTypeQueryDto $dto,
        GetAllAttributeCategoryDealTypesForAdminAction $action,
        GetAllCategoriesForParametersAction $getAllCategoriesForParametersAction
    ): Response {
        $list = $action($dto);
        $d = [
            'categories' => $getAllCategoriesForParametersAction(AnnouncementType::ESTATE),
            'deal_types' => DealType::forDashboard(),
            'input_types' => InputType::forDashboard(),
            'attributes' => $list->data,
            'pagination' => $list->pagination
        ];
        return $this->render('admin/real-estate/list.html.twig', [
            'categories' => $getAllCategoriesForParametersAction(AnnouncementType::ESTATE),
            'deal_types' => DealType::forDashboard(),
            'input_types' => InputType::forDashboard(),
            'attributes' => $list->data,
            'pagination' => $list->pagination
        ]);
    }
}
