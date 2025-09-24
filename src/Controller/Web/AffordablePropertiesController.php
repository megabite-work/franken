<?php

namespace App\Controller\Web;

use App\Action\Announcement\GetAllAnnouncementsForDashboardAction;
use App\Action\Announcement\GetCountAndPriceAnnouncementsForDashboardAction;
use App\Dto\Announcement\AnnouncementQueryDto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route(path: '/affordable-properties', name: 'affordable_property_')]
class AffordablePropertiesController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(
        #[MapQueryString(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin']
        )] AnnouncementQueryDto $dto,
        GetAllAnnouncementsForDashboardAction $action,
        GetCountAndPriceAnnouncementsForDashboardAction $countAndPriceAction
    ): Response {
        $list = $action($dto);

        return $this->render('admin/affordable-property/list.html.twig', array_merge(
            [
                'announcements' => $list->data,
                'pagination' => $list->pagination,
                'locations' => json_decode($this->forward('App\Controller\Admin\LocationController::list')->getContent(), true)['data'],
                'categories' => json_decode($this->forward('App\Controller\Admin\CategoryController::list')->getContent(), true)['data'],
                'types' => json_decode($this->forward('App\Controller\Admin\CategoryDealTypeController::list')->getContent(), true)['data'],
            ],
            $countAndPriceAction($dto)
        ));
    }
}
