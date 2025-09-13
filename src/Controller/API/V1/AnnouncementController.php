<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\Announcement\CreateRealEstateAnnouncementAction;
use App\Action\Announcement\CreateUserCarAnnouncementAction;
use App\Action\Announcement\DeleteAnnouncementAction;
use App\Action\Announcement\GetAllAnnouncementsAction;
use App\Action\Announcement\GetAnnouncementByIdAction;
use App\Action\Announcement\GetSimilarAnnouncementAction;
use App\Action\Announcement\UpdateAnnouncementStatusAction;
use App\Action\Announcement\UpdateRealEstateAnnouncementAction;
use App\Action\Announcement\UpdateUserCarAnnouncementAction;
use App\Action\Announcement\ViewAnnouncementContactAction;
use App\Controller\AbstractController;
use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Announcement\AnnouncementQueryDto;
use App\Dto\Announcement\MarketDto;
use App\Dto\Announcement\MetroStationDto;
use App\Dto\Announcement\RealEstateAnnouncementRequestDto;
use App\Dto\Announcement\UpdateAnnouncementStatusDto;
use App\Dto\Announcement\UserCarAnnouncementRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Announcement;
use App\Entity\UserDevice;
use App\Exception\ErrorException;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/announcements', format: 'json')]
#[OA\Tag(name: 'Announcement')]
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
                                ref: new Model(type: AnnouncementDto::class, groups: ['client']),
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
            serializationContext: ['groups' => ['client']],
            validationGroups: ['client']
        )] AnnouncementQueryDto $dto,
        GetAllAnnouncementsAction $action,
    ): JsonResponse {
        return $this->indexResponse($action($dto, $this->getUser()));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get announcement by id',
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
                            ref: new Model(type: AnnouncementDto::class, groups: ['client']),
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
    public function show(int $id, Request $request, GetAnnouncementByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Announcement::class);
        $deviceToken = null;
        if ($request->headers->has('Device-Token')) {
            $deviceToken = $request->headers->get('Device-Token');
            $this->existsValidate($deviceToken, UserDevice::class, 'deviceToken');
        } elseif ($this->getUser()) {
            $deviceToken = $this->getUser();
        } else {
            throw new ErrorException('Announcement', 'User or device token not found');
        }

        return $this->successResponse($action($id, $deviceToken));
    }

    #[Route(path: "/{id<\d+>}/similar", methods: ['GET'])]
    #[OA\Get(
        summary: 'List of similar announcements',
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
                                ref: new Model(type: AnnouncementDto::class, groups: ['client']),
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
    public function similar(int $id, GetSimilarAnnouncementAction $similarAction, GetAllAnnouncementsAction $action): JsonResponse
    {
        $this->existsValidate($id, Announcement::class);
        $dto = $similarAction($id);

        return $this->indexResponse($action($dto, $this->getUser()));
    }

    #[Route(path: '/estate', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create real estate announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: RealEstateAnnouncementRequestDto::class, groups: ['create'])
            ),
            description: 'Real estate announcement data.',
            required: true
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    ref: new Model(type: AnnouncementDto::class, groups: ['client'])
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
    public function createEstate(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
        )] RealEstateAnnouncementRequestDto $dto,
        CreateRealEstateAnnouncementAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dto, $this->getUser()), Response::HTTP_CREATED);
    }

    #[Route(path: '/car', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create user car announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UserCarAnnouncementRequestDto::class, groups: ['create'])
            ),
            description: 'User car announcement data.',
            required: true
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    ref: new Model(type: AnnouncementDto::class, groups: ['client'])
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
    public function createCar(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
        )] UserCarAnnouncementRequestDto $dto,
        CreateUserCarAnnouncementAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dto, $this->getUser()), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}/status", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update announcement status',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UpdateAnnouncementStatusDto::class, groups: ['client'])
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
        int $id,
        #[MapRequestPayload(
            serializationContext: ['groups' => ['client']],
            validationGroups: ['client']
        )]
        UpdateAnnouncementStatusDto $dto,
        UpdateAnnouncementStatusAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Announcement::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}/estate", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update real estate announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: RealEstateAnnouncementRequestDto::class, groups: ['update'])
            ),
            description: 'Real estate announcement data.',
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
    public function updateEstate(
        int $id,
        #[MapRequestPayload(
            serializationContext: ['groups' => ['update']],
            validationGroups: ['update']
        )]
        RealEstateAnnouncementRequestDto $dto,
        UpdateRealEstateAnnouncementAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Announcement::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}/car", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update user car announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UserCarAnnouncementRequestDto::class, groups: ['update'])
            ),
            description: 'User car announcement data.',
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
    public function updateCar(
        int $id,
        #[MapRequestPayload(
            serializationContext: ['groups' => ['update']],
            validationGroups: ['update']
        )]
        UserCarAnnouncementRequestDto $dto,
        UpdateUserCarAnnouncementAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Announcement::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete announcement',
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
    public function delete(int $id, DeleteAnnouncementAction $action): JsonResponse
    {
        $this->existsValidate($id, Announcement::class);
        $action($id);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}/contact", methods: ['POST'])]
    #[OA\Post(
        summary: 'View contact announcement',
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
    public function contact(
        int $id,
        Request $request,
        ViewAnnouncementContactAction $action,
        #[MapQueryParameter(name: 'from_balance')] ?bool $fromBalance = false,
    ): JsonResponse {
        $this->existsValidate($id, Announcement::class);
        $deviceToken = null;

        if (null === $this->getUser() && $request->headers->has('Device-Token')) {
            $deviceToken = $request->headers->get('Device-Token');
            $this->existsValidate($deviceToken, UserDevice::class, 'deviceToken');
        } elseif (null !== $this->getUser()) {
            $deviceToken = $this->getUser();
        } else {
            throw new ErrorException('Announcement', 'User or device token not found');
        }

        $action($id, $deviceToken, $fromBalance);

        return $this->emptyResponse();
    }

    #[Route(path: '/metro', methods: ['GET'])]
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
    public function metroStations(#[MapQueryParameter] ?string $search = null): JsonResponse
    {
        return $this->successResponse(MetroStationDto::fromArray($search));
    }

    #[Route(path: '/markets', methods: ['GET'])]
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
    public function market(#[MapQueryParameter] bool $isFarmer = true, #[MapQueryParameter] ?string $search = null): JsonResponse
    {
        return $this->successResponse(
            $isFarmer
                ? MarketDto::farmerMarkets($search)
                : MarketDto::constructionMarkets($search)
        );
    }
}
