<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Dto\RealEstate\RealEstateDto;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserAnnouncementAccess\UserAnnouncementAccessDto;
use App\Dto\User\UserActivityRequestDto;
use App\Dto\User\UserDto;
use App\Entity\User;
use App\Manager\UserActivityManager;
use App\Manager\UserAnnouncementAccessManager;
use App\Manager\UserManager;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/users", format: 'json')]
#[OA\Tag(name: 'User')]
class UserController extends AbstractController
{
    public function __construct(
        private UserManager $userManager,
    ) {}

    #[Route(path: "/profile", methods: ["GET"])]
    #[OA\Get(
        summary: 'User profile',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    ref: new Model(type: UserDto::class),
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
    public function profile(): JsonResponse
    {
        return $this->successResponse($this->userManager->profile($this->getUser()->getId()));
    }

    #[Route(path: "/activity", methods: ["POST"])]
    #[OA\Post(
        summary: 'User activity',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UserActivityRequestDto::class)
            ),
            description: "User activity data.",
            required: true
        ),
        responses: [
            new OA\Response(
                response: 200,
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
    public function activity(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin'],
        )] UserActivityRequestDto $dto,
        UserActivityManager $userActivityManager
    ): JsonResponse {
        $userActivityManager->trackActivity($this->getUser(), $dto);

        return $this->emptyResponse(Response::HTTP_OK);
    }

    #[Route(path: "/{id<\d+>}/buyed-announcements", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of buyed announcements for user',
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
                                ref: new Model(type: UserAnnouncementAccessDto::class),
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
    public function buyedAnnouncements(int $id, UserAnnouncementAccessManager $userAnnouncementAccessManager): JsonResponse
    {
        $this->existsValidate($id, User::class);
        
        return $this->indexResponse($userAnnouncementAccessManager->list($id));
    }

    #[Route(path: "/fetch", methods: ["POST"])]
    #[OA\Get(
        summary: 'Synchronize real estate and user cars',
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
                                ref: new Model(type: RealEstateDto::class),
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
    public function fetch(): JsonResponse
    {
        return $this->successResponse($this->userManager->fetch($this->getUser()));
    }
}
