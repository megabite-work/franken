<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\UserFavorite\CreateUserFavoriteAction;
use App\Action\UserFavorite\DeleteUserFavoriteAction;
use App\Action\UserFavorite\GetAllUserFavoritesByUserAction;
use App\Action\UserFavorite\GetUserFavoriteByIdAction;
use App\Action\UserFavorite\ToggleUserFavoriteAnnouncementAction;
use App\Action\UserFavorite\UpdateUserFavoriteAction;
use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserFavorite\UserFavoriteDto;
use App\Dto\UserFavorite\UserFavoriteQueryDto;
use App\Dto\UserFavorite\UserFavoriteRequestDto;
use App\Entity\Announcement;
use App\Entity\UserFavorite;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/user-favorites', format: 'json')]
#[OA\Tag(name: 'User Favorite')]
class UserFavoriteController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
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
    public function list(#[MapQueryString] UserFavoriteQueryDto $dto, GetAllUserFavoritesByUserAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto, $this->getUser()));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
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
    public function show(int $id, GetUserFavoriteByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, UserFavorite::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: '', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create user favorite',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UserFavoriteRequestDto::class, groups: ['create'])
            ),
            description: 'User favorite data.',
            required: true
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            ref: new Model(type: UserFavoriteDto::class),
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
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
        )] UserFavoriteRequestDto $dto,
        CreateUserFavoriteAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dto, $this->getUser()), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update user favorite',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UserFavoriteRequestDto::class, groups: ['update'])
            ),
            description: 'UserFavorite data.',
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
        UserFavoriteRequestDto $dto,
        int $id,
        UpdateUserFavoriteAction $action,
    ): JsonResponse {
        $this->existsValidate($id, UserFavorite::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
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
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function delete(int $id, DeleteUserFavoriteAction $action): JsonResponse
    {
        $this->existsValidate($id, UserFavorite::class);
        $action($id);

        return $this->emptyResponse();
    }

    #[Route(path: "/{announcement_id<\d+>}/toggle", methods: ['POST'])]
    #[OA\Delete(
        summary: 'Toggle UserFavorite',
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
    public function toggle(int $id, ToggleUserFavoriteAnnouncementAction $action): JsonResponse
    {
        $this->existsValidate($id, Announcement::class);
        $action($id, $this->getUser());

        return $this->emptyResponse();
    }
}
