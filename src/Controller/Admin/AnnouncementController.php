<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\Announcement\AnnouncementActivatedAndDeactivatedAction;
use App\Action\Announcement\GetAllAnnouncementsForDashboardAction;
use App\Action\Announcement\GetAnnouncementByIdAction;
use App\Action\Announcement\ToggleAnnouncementFrozenAction;
use App\Action\Announcement\UpdateAnnouncementStatusAction;
use App\Action\Announcement\UpdateRealEstateAnnouncementForModeratorAction;
use App\Controller\AbstractController;
use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Announcement\AnnouncementQueryDto;
use App\Dto\Announcement\UpdateAnnouncementStatusDto;
use App\Dto\Announcement\UpdateRealEstateAnnouncementForModeratorDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Announcement;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/announcements', format: 'json', name: 'announcement_')]
#[OA\Tag(name: 'Admin Announcements')]
class AnnouncementController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of announcements',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: new Model(type: AnnouncementDto::class, groups: ['admin']),
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function list(
        #[MapQueryString(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin']
        )] AnnouncementQueryDto $dto,
        GetAllAnnouncementsForDashboardAction $action,
    ): JsonResponse {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get announcement by id',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            ref: new Model(type: AnnouncementDto::class, groups: ['admin']),
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function show(int $id, GetAnnouncementByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Announcement::class);
        /** @var \App\Entity\AbstractUser $user */
        $user = $this->getUser();

        return $this->successResponse($action($id, $user));
    }

    #[Route(path: "/{id<\d+>}/moderate", methods: ['PATCH'], name: 'moderate')]
    #[OA\Patch(
        summary: 'Update announcement for moderation',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UpdateRealEstateAnnouncementForModeratorDto::class, groups: ['update'])
            ),
            description: 'Announcement data.',
            required: true
        ),
        responses: [
            new OA\Response(
                response: 204,
                description: 'Successfully.',
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function moderate(
        int $id,
        #[MapRequestPayload(
            serializationContext: ['groups' => ['update']],
            validationGroups: ['update']
        )]
        UpdateRealEstateAnnouncementForModeratorDto $dto,
        UpdateRealEstateAnnouncementForModeratorAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Announcement::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update announcement status',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UpdateAnnouncementStatusDto::class, groups: ['moderator'])
            ),
            description: 'Announcement data.',
            required: true
        ),
        responses: [
            new OA\Response(
                response: 204,
                description: 'Successfully.',
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function updateStatus(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['moderator']],
            validationGroups: ['moderator']
        )]
        UpdateAnnouncementStatusDto $dto,
        int $id,
        UpdateAnnouncementStatusAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Announcement::class);
        $action($id, $dto, $this->getUser());

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}/toggle", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Activated or deactivated announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UpdateAnnouncementStatusDto::class, groups: ['admin'])
            ),
            description: 'Announcement data.',
            required: true
        ),
        responses: [
            new OA\Response(
                response: 204,
                description: 'Successfully.',
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function toggle(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin']
        )]
        UpdateAnnouncementStatusDto $dto,
        int $id,
        AnnouncementActivatedAndDeactivatedAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Announcement::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: '/cheap', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of cheap announcements',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: new Model(type: AnnouncementDto::class, groups: ['admin']),
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function cheap(
        #[MapQueryString(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin']
        )] AnnouncementQueryDto $dto,
        GetAllAnnouncementsForDashboardAction $action,
    ): JsonResponse {
        return $this->indexResponse($action($dto));
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route(path: "/{id<\d+>}/frozen", methods: ['PATCH'], name: 'frozen')]
    #[OA\Patch(
        summary: 'Toggle announcement frozen',
        responses: [
            new OA\Response(
                response: 204,
                description: 'Successfully.',
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function frozen(
        int $id,
        ToggleAnnouncementFrozenAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Announcement::class);
        $action($id);

        return $this->emptyResponse();
    }
}
