<?php

namespace App\Controller\Web;

use App\Action\Partner\GetAllPartnersListAction;
use App\Action\Staff\GetAllModerationsAction;
use App\Action\Staff\GetAllModeratorsAction;
use App\Action\Staff\GetAnnouncementByModeratorAction;
use App\Action\Staff\GetStaffByIdAction;
use App\Dto\Staff\ModerationsQueryDto;
use App\Dto\Staff\StaffQueryDto;
use App\Dto\Service\ServiceQueryDto;
use App\Enum\ModeratorType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/moderators', name: 'moderator_')]
class ModeratorController extends AbstractController
{
    public function __construct(
        public ServiceQueryDto $service,
    ) {}

    #[IsGranted('ROLE_ADMIN')]
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(#[MapQueryString] StaffQueryDto $dto, GetAllModeratorsAction $action): Response
    {
        $list = $action($dto);
        $moderators = $list->data;
        $count = 0;
        $acceptedCount = 0;
        $rejectedCount = 0;
        $avgModerationTime = 0;
        $moderatorsCount = count($moderators);

        foreach ($moderators as $moderator) {
            $count += $moderator->count;
            $acceptedCount += $moderator->acceptedCount;
            $rejectedCount += $moderator->rejectedCount;
            $avgModerationTime += $moderator->avgModerationTime;
        }

        if ($moderatorsCount > 0) {
            $avgModerationTime = round($avgModerationTime / $moderatorsCount);
        }

        return $this->render('admin/moderator/list.html.twig', [
            'moderators' => $list->data,
            'pagination' => $list->pagination,
            'count' => $count,
            'acceptedCount' => $acceptedCount,
            'rejectedCount' => $rejectedCount,
            'avgModerationTime' => $avgModerationTime,
            'moderatorsCount' => $moderatorsCount
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id<\d+>}/ad-posting', name: 'ad_posting_list', methods: ['GET'])]
    public function adPostingList(
        #[MapQueryString] ModerationsQueryDto $dto,
        int $id,
        GetAllModerationsAction $action,
        GetStaffByIdAction $getStaffByIdAction
    ): Response {
        $list = $action($id, $dto);

        return $this->render('admin/moderator/ad-posting-list.html.twig', [
            'id' => $id,
            'moderator' => $getStaffByIdAction($id),
            'moderations' => $list->data,
            'pagination' => $list->pagination,
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id}/services', name: 'service_list', methods: ['GET'])]
    public function serviceList(
        #[MapQueryString] ModerationsQueryDto $dto,
        int $id,
        GetAllModerationsAction $action,
        GetStaffByIdAction $getStaffByIdAction
    ): Response {
        $list = $action($id, $dto);

        return $this->render('admin/moderator/service-list.html.twig', [
            'id' => $id,
            'moderator' => $getStaffByIdAction($id),
            'moderations' => $list->data,
            'pagination' => $list->pagination,
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id}/ad-posting/{announcementId}', name: 'ad_posting_detail', methods: ['GET'])]
    public function adPostingDetail(int $id, int $announcementId, GetAnnouncementByModeratorAction $action): Response
    {
        return $this->render('admin/moderator/ad-posting-detail.html.twig', [
            'id' => $id,
            'announcement' => $action($id, $announcementId),
        ]);
    }

    #[IsGranted('ROLE_MODERATOR')]
    #[Route('/{id}/moderations/{announcementId}/announcement', name: 'announcement_detail', methods: ['GET'])]
    public function announcementDetail(int $id, int $announcementId, GetAnnouncementByModeratorAction $action, GetStaffByIdAction $getStaffByIdAction, GetAllPartnersListAction $getAllPartnersListAction,): Response
    {
        $moderator = $getStaffByIdAction($id);
        $partners = $moderator->type === ModeratorType::SERVICE ? $getAllPartnersListAction() : [];

        return $this->render('moderator/announcement/view.html.twig', [
            'id' => $id,
            'announcement' => $action($id, $announcementId),
            'partners' => $partners,
        ]);
    }

    #[IsGranted('ROLE_MODERATOR')]
    #[Route('/{id}/moderations', name: 'moderation_list', methods: ['GET'])]
    public function moderationList(
        #[MapQueryString] ModerationsQueryDto $dto,
        int $id,
        GetAllModerationsAction $action,
        GetStaffByIdAction $getStaffByIdAction,
        GetAllPartnersListAction $getAllPartnersListAction,
    ): Response {
        $moderator = $getStaffByIdAction($id);
        $dto->moderatorType = $moderator->type->value;
        $list = $action($id, $dto);
        $partners = $moderator->type === ModeratorType::SERVICE ? $getAllPartnersListAction() : [];

        return $this->render("moderator/{$moderator->type->value}/list.html.twig", [
            'id' => $id,
            'moderator' => $moderator,
            'moderations' => $list->data,
            'pagination' => $list->pagination,
            'partners' => $partners,
        ]);
    }
}
