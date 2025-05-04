<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\RealEstateAnnouncement\CreateRealEstateAnnouncementAction;
use App\Action\RealEstateAnnouncement\DeleteRealEstateAnnouncementAction;
use App\Action\RealEstateAnnouncement\GetAllRealEstateAnnouncementsAction;
use App\Action\RealEstateAnnouncement\GetRealEstateAnnouncementByIdAction;
use App\Action\RealEstateAnnouncement\UpdateRealEstateAnnouncementAction;
use App\Action\RealEstateAnnouncement\UpdateStatusRealEstateAnnouncementAction;
use App\Action\RealEstateAnnouncement\ViewContactRealEstateAnnouncementAction;
use App\Controller\AbstractController;
use App\Dto\RealEstateAnnouncement\MarketDto;
use App\Dto\RealEstateAnnouncement\MetroStationDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementRequestDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementUpdateStatusDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\RealEstateAnnouncement;
use App\Entity\UserDevice;
use App\Exception\ErrorException;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/real-estate-announcements", format: 'json')]
#[OA\Tag(name: 'Real Estate Announcement')]
class RealEstateAnnouncementController extends AbstractController
{
    #[Route(path: "", methods: ["GET"])]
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
                                ref: new Model(type: RealEstateAnnouncementDto::class, groups: ['client']),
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
    #[Security(name: null)]
    public function list(
        #[MapQueryString(
            serializationContext: ['groups' => ['client']],
            validationGroups: ['client']
        )] RealEstateAnnouncementQueryDto $dto,
        GetAllRealEstateAnnouncementsAction $action
    ): JsonResponse {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get real estate announcement',
        parameters: [
            new OA\Parameter(
                name: 'Device-Token',
                in: 'header',
                description: 'Device token',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
        ],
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
                            ref: new Model(type: RealEstateAnnouncementDto::class, groups: ['client']),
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
    #[Security(name: null)]
    public function show(int $id, Request $request, GetRealEstateAnnouncementByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, RealEstateAnnouncement::class);

        $deviceToken = null;
        if ($request->headers->has('Device-Token')) {
            $deviceToken = $request->headers->get('Device-Token');
            $this->existsValidate($deviceToken, UserDevice::class, 'deviceToken');
        }

        return $this->successResponse($action($id, $this->getUser(), $deviceToken));
    }

    #[Route(path: "", methods: ["POST"])]
    #[OA\Post(
        summary: 'Create real estate announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: RealEstateAnnouncementRequestDto::class, groups: ['create'])
            ),
            description: "Real estate announcement data.",
            required: true
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    ref: new Model(type: RealEstateAnnouncementDto::class, groups: ['client'])
                ),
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
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
        )] RealEstateAnnouncementRequestDto $dto,
        CreateRealEstateAnnouncementAction $action
    ): JsonResponse {
        return $this->successResponse($action($dto, $this->getUser()), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}/status", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update real estate announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: RealEstateAnnouncementUpdateStatusDto::class, groups: ['client'])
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
    public function updateStatus(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['client']],
            validationGroups: ['client']
        )]
        RealEstateAnnouncementUpdateStatusDto $dto,
        int $id,
        UpdateStatusRealEstateAnnouncementAction $action
    ): JsonResponse {
        $this->existsValidate($id, RealEstateAnnouncement::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update real estate announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: RealEstateAnnouncementRequestDto::class, groups: ['update'])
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
    public function update(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['update']],
            validationGroups: ['update']
        )]
        RealEstateAnnouncementRequestDto $dto,
        int $id,
        UpdateRealEstateAnnouncementAction $action
    ): JsonResponse {
        $this->existsValidate($id, RealEstateAnnouncement::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["DELETE"])]
    #[OA\Delete(
        summary: 'Delete Real estate announcement',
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
    public function delete(int $id, DeleteRealEstateAnnouncementAction $action): JsonResponse
    {
        $this->existsValidate($id, RealEstateAnnouncement::class);
        $action($id);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}/contact", methods: ["POST"])]
    #[OA\Post(
        summary: 'View contact real estate announcement',
        parameters: [
            new OA\Parameter(
                name: 'Device-Token',
                in: 'header',
                description: 'Device token',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
        ],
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
    #[Security(name: null)]
    public function contact(int $id, Request $request, ViewContactRealEstateAnnouncementAction $action, #[MapQueryParameter] ?bool $fromBalance = false): JsonResponse
    {
        $this->existsValidate($id, RealEstateAnnouncement::class);

        if ($this->getUser() === null && $request->headers->has('Device-Token')) {
            $deviceToken = $request->headers->get('Device-Token');
            $this->existsValidate($deviceToken, UserDevice::class, 'deviceToken');
            $action->contactByDeviceToken($id, $deviceToken);
        } else if ($this->getUser() !== null) {
            $action->contact($id, $this->getUser(), $fromBalance);
        } else {
            throw new ErrorException('Announcement', 'User or device token not found');
        }

        return $this->emptyResponse();
    }

    #[Route(path: "/metro", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get metro stations',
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
                                ref: new Model(type: MetroStationDto::class),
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
    public function metroStations(): JsonResponse
    {
        return $this->successResponse(MetroStationDto::fromArray());
    }

    #[Route(path: "/markets", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get markets',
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
                                ref: new Model(type: MarketDto::class),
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
    public function market(#[MapQueryParameter] bool $isFarmer = true): JsonResponse
    {
        return $this->successResponse(
            $isFarmer
                ? MarketDto::farmerMarkets()
                : MarketDto::constructionMarkets()
        );
    }
}
