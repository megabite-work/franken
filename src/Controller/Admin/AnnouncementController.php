<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\Announcement\GetAllAnnouncementsAction;
use App\Action\Announcement\GetAnnouncementByIdAction;
use App\Action\Announcement\UpdateAnnouncementStatusAction;
use App\Controller\AbstractController;
use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Announcement\AnnouncementQueryDto;
use App\Dto\Announcement\UpdateAnnouncementStatusDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementUpdateStatusDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Announcement;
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
                                ref: new Model(type: AnnouncementDto::class, groups: ['admin']),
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
        )] AnnouncementQueryDto $dto,
        GetAllAnnouncementsAction $action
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
                            ref: new Model(type: AnnouncementDto::class, groups: ['admin']),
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
    public function showRealEstate(int $id, GetAnnouncementByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Announcement::class);

        return $this->successResponse($action($id, $this->getUser()));
    }

    #[Route(path: "/real-estates/{id<\d+>}/status", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update real estate announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UpdateAnnouncementStatusDto::class, groups: ['admin'])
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
        UpdateAnnouncementStatusAction $action
    ): JsonResponse {
        $this->existsValidate($id, Announcement::class);
        $action($id, $dto, $this->getUser());

        return $this->emptyResponse();
    }
}
