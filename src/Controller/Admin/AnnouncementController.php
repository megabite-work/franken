<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\RealEstateAnnouncement\GetAllRealEstateAnnouncementsAction;
use App\Action\RealEstateAnnouncement\GetRealEstateAnnouncementByIdAction;
use App\Action\RealEstateAnnouncement\UpdateStatusRealEstateAnnouncementAction;
use App\Action\UserCarAnnouncement\GetAllUserCarAnnouncementsAction;
use App\Action\UserCarAnnouncement\GetUserCarAnnouncementByIdAction;
use App\Action\UserCarAnnouncement\UpdateStatusUserCarAnnouncementAction;
use App\Controller\AbstractController;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementUpdateStatusDto;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementUpdateStatusDto;
use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/announcements", format: 'json', name: 'announcements_')]
#[OA\Tag(name: 'Admin Announcements')]
class AnnouncementController extends AbstractController
{

    #[Route(path: "", methods: ["GET"], name: 'list', format: 'html')]
    public function viewList(): Response
    {
        return $this->render('admin/announcement/list.html.twig');
    }

    #[Route(path: "/real-estates", methods: ["GET"], name: 'real_estates', format: 'html')]
    public function viewRealEstatesList(): Response
    {
        return $this->render('admin/announcement/real-estates.html.twig');
    }
    
    #[Route(path: "/real-estates", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of real estate announcements',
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
                                ref: new Model(type: RealEstateAnnouncementDto::class, groups: ['admin']),
                            )
                        )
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
    public function listRealEstates(
        #[MapQueryString(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin']
        )] RealEstateAnnouncementQueryDto $dto,
        GetAllRealEstateAnnouncementsAction $action
    ): JsonResponse {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/user-cars", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of user car announcements',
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
                                ref: new Model(type: UserCarAnnouncementDto::class, groups: ['admin']),
                            )
                        )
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
    public function listUserCars(
        #[MapQueryString(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin']
        )] UserCarAnnouncementQueryDto $dto,
        GetAllUserCarAnnouncementsAction $action
    ): JsonResponse {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}/real-estates", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get real estate announcement',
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
                            ref: new Model(type: RealEstateAnnouncementDto::class, groups: ['admin']),
                        )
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
    public function showRealEstate(int $id, GetRealEstateAnnouncementByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, RealEstateAnnouncement::class);

        return $this->successResponse($action($id, $this->getUser()));
    }

    #[Route(path: "/{id<\d+>}/user-cars", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get user car announcement',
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
                            ref: new Model(type: UserCarAnnouncementDto::class, groups: ['admin']),
                        )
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
    public function showUserCar(int $id, GetUserCarAnnouncementByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, UserCarAnnouncement::class);

        return $this->successResponse($action($id, $this->getUser()));
    }

    #[Route(path: "/real-estates/{id<\d+>}/status", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update real estate announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: RealEstateAnnouncementUpdateStatusDto::class, groups: ['admin'])
            ),
            description: "Real estate announcement data.",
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
    public function updateStatusRealEstate(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin']
        )]
        RealEstateAnnouncementUpdateStatusDto $dto,
        int $id,
        UpdateStatusRealEstateAnnouncementAction $action
    ): JsonResponse {
        $this->existsValidate($id, RealEstateAnnouncement::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/user-cars/{id<\d+>}/status", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update user car announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UserCarAnnouncementUpdateStatusDto::class, groups: ['admin'])
            ),
            description: "User car announcement data.",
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
    public function updateStatusUserCar(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin']
        )]
        UserCarAnnouncementUpdateStatusDto $dto,
        int $id,
        UpdateStatusUserCarAnnouncementAction $action
    ): JsonResponse {
        $this->existsValidate($id, UserCarAnnouncement::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }
}
