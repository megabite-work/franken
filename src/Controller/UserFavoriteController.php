<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\UserFavorite\UserFavoriteDto;
use App\Dto\UserFavorite\UserFavoriteQueryDto;
use App\Dto\UserFavorite\UserFavoriteRequestDto;
use App\Service\UserFavoriteService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/api/user-favorites", format: 'json')]
#[OA\Tag(name: 'User Favorite')]
class UserFavoriteController extends AbstractController
{
    public function __construct(
        private UserFavoriteService $userFavoriteService
    ) {}

    #[Route(path: "", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of user favorites',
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
                                ref: new Model(type: UserFavoriteDto::class),
                            )
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'error',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'path',
                                        type: 'string',
                                        example: 'Error path',
                                        description: 'The path of the file that caused the error.'
                                    ),
                                    new OA\Property(
                                        property: 'error',
                                        type: 'string',
                                        example: 'Error message',
                                        description: 'The error message.'
                                    ),
                                ]
                            )
                        )
                    ]

                )
            ),
        ]
    )]
    #[Security(name: null)]
    public function list(#[MapQueryString] UserFavoriteQueryDto $dto): JsonResponse
    {
        return $this->indexResponse($this->userFavoriteService->list($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get user favorite',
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
                            ref: new Model(type: UserFavoriteDto::class),
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'error',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'path',
                                        type: 'string',
                                        example: 'Error path',
                                        description: 'The path of the file that caused the error.'
                                    ),
                                    new OA\Property(
                                        property: 'error',
                                        type: 'string',
                                        example: 'Error message',
                                        description: 'The error message.'
                                    ),
                                ]
                            )
                        )
                    ]

                )
            ),
        ]
    )]
    #[Security(name: null)]
    public function show(int $id): JsonResponse
    {
        $this->existsValidate($id, 'App\Entity\UserFavorite');

        return $this->successResponse($this->userFavoriteService->show($id));
    }

    #[Route(path: "", methods: ["POST"])]
    #[OA\Post(
        summary: 'Create user favorite',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UserFavoriteRequestDto::class, groups: ['create'])
            ),
            description: "User favorite data.",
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
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'error',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'path',
                                        type: 'string',
                                        example: 'Error path',
                                        description: 'The path of the file that caused the error.'
                                    ),
                                    new OA\Property(
                                        property: 'error',
                                        type: 'string',
                                        example: 'Error message',
                                        description: 'The error message.'
                                    ),
                                ]
                            )
                        )
                    ]

                )
            ),
        ]
    )]
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
        )] UserFavoriteRequestDto $dto
    ): JsonResponse {
        $this->userFavoriteService->create($dto, $this->getUser());

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update user favorite',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UserFavoriteRequestDto::class, groups: ['update'])
            ),
            description: "UserFavorite data.",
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
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'error',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'path',
                                        type: 'string',
                                        example: 'Error path',
                                        description: 'The path of the file that caused the error.'
                                    ),
                                    new OA\Property(
                                        property: 'error',
                                        type: 'string',
                                        example: 'Error message',
                                        description: 'The error message.'
                                    ),
                                ]
                            )
                        )
                    ]

                )
            ),
        ]
    )]
    public function update(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['update']],
            validationGroups: ['update']
        )]
        UserFavoriteRequestDto $dto,
        int $id
    ): JsonResponse {
        $this->existsValidate($id, 'App\Entity\UserFavorite');
        $this->userFavoriteService->update($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["DELETE"])]
    #[OA\Delete(
        summary: 'Delete UserFavorite',
        responses: [
            new OA\Response(
                response: 204,
                description: 'Successfully.',
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'error',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'path',
                                        type: 'string',
                                        example: 'Error path',
                                        description: 'The path of the file that caused the error.'
                                    ),
                                    new OA\Property(
                                        property: 'error',
                                        type: 'string',
                                        example: 'Error message',
                                        description: 'The error message.'
                                    ),
                                ]
                            )
                        )
                    ]

                )
            ),
        ]
    )]
    public function delete(int $id): JsonResponse
    {
        $this->existsValidate($id, 'App\Entity\UserFavorite');
        $this->userFavoriteService->delete($id);

        return $this->emptyResponse();
    }
}
