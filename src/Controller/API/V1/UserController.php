<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserAnnouncementAccess\UserAnnouncementAccessDto;
use App\Dto\User\UserActivityRequestDto;
use App\Dto\User\UserDto;
use App\Entity\UserActivity;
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

    #[Route(path: "/me", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get user by token. If user not found, return null.',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Get user by token. If user not found, return null.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            ref: new Model(type: UserDto::class),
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
    public function me(): JsonResponse
    {
        return $this->successResponse(
            $this->getUser() !== null
                ? $this->userManager->me($this->getUser()->getId())
                : null
        );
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

    #[Route(path: "{id<\d+>}/buyed-announcements", methods: ["GET"])]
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
    public function buyedAnnouncements(UserAnnouncementAccessManager $userAnnouncementAccessManager): JsonResponse
    {
        return $this->indexResponse($userAnnouncementAccessManager->list());
    }
}
