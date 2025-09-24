<?php

declare(strict_types=1);

namespace App\Controller\Web;

use App\Action\Announcement\GetAllAnnouncementsForDashboardAction;
use App\Action\Announcement\GetAnnouncementByIdAction;
use App\Action\Announcement\GetCountAndPriceAnnouncementsForDashboardAction;
use App\Controller\AbstractController;
use App\Dto\Announcement\AnnouncementQueryDto;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route(path: '/announcements', format: 'html', name: 'announcement_')]
class AnnouncementController extends AbstractController
{
    #[Route(path: '', methods: ['GET'], name: 'list')]
    public function list(
        #[MapQueryString(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin']
        )] AnnouncementQueryDto $dto,
        GetAllAnnouncementsForDashboardAction $action,
        GetCountAndPriceAnnouncementsForDashboardAction $countAndPriceAction
    ): Response {
        $list = $action($dto);

        return $this->render(
            'admin/announcement/list.html.twig',
            array_merge(
                [
                    'announcements' => $list->data,
                    'pagination' => $list->pagination,
                ],
                $this->getOptions(),
                $countAndPriceAction($dto)
            )
        );
    }

    #[Route(path: '/{id}', methods: ['GET'], name: 'view')]
    public function view(int $id, GetAnnouncementByIdAction $action): Response
    {
        return $this->render('admin/announcement/view.html.twig', [
            'announcement' => $action($id),
        ]);
    }

    private function getOptions(): array
    {
        return [
            'locations' => json_decode($this->forward('App\Controller\Admin\LocationController::list')->getContent(), true)['data'],
            'categories' => json_decode($this->forward('App\Controller\Admin\CategoryController::list')->getContent(), true)['data'],
            'types' => json_decode($this->forward('App\Controller\Admin\CategoryDealTypeController::list')->getContent(), true)['data'],
        ];
    }
}
