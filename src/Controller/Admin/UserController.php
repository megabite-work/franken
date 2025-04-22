<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AbstractController;
use App\Dto\Auth\RegisterDto;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserAnnouncementAccess\UserAnnouncementAccessDto;
use App\Dto\UserCarAnnouncement\UserQueryDto;
use App\Dto\User\UserDto;
use App\Entity\User;
use App\Manager\UserAnnouncementAccessManager;
use App\Manager\UserManager;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: "/users", format: 'json')]
#[OA\Tag(name: 'Admin User')]
class UserController extends AbstractController
{
    public function __construct(
        private UserManager $userManager,
        ValidatorInterface $validator
    ) {
        $this->validator = $validator;
    }

    #[Route(path: "", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of users',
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
                                ref: new Model(type: UserDto::class),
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
    public function list(
        #[MapQueryString(serializationContext: ['groups' => ['admin']], validationGroups: ['admin'])] UserQueryDto $dto
    ): JsonResponse {
        return $this->indexResponse($this->userManager->list($dto));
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
    public function buyedAnnouncements(int $id, UserAnnouncementAccessManager $userAnnouncementAccessManager): JsonResponse
    {
        $this->existsValidate($id, User::class);
        
        return $this->indexResponse($userAnnouncementAccessManager->list($id));
    }

    #[Route(path: "/{id<\d+>}", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get user by id',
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
    public function show(int $id): JsonResponse
    {
        $this->existsValidate($id, 'App\Entity\User');

        return $this->successResponse($this->userManager->show($id));
    }

    #[Route(path: "", methods: ["POST"])]
    #[OA\Post(
        summary: 'Create administrative personal',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: RegisterDto::class, groups: ['admin'])
            ),
            description: "User data.",
            required: true
        ),
        responses: [
            new OA\Response(
                response: 201,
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
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin'],
        )] RegisterDto $dto
    ): JsonResponse {
        $this->userManager->createAdministrativePersonal($dto);

        return $this->emptyResponse(Response::HTTP_CREATED);
    }
}
