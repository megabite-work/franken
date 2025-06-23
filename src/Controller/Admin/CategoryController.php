<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\Category\CreateCategoryAction;
use App\Action\Category\DeleteCategoryAction;
use App\Action\Category\GetAllCategoriesAction;
use App\Action\Category\GetCategoryByIdAction;
use App\Action\Category\UpdateCategoryAction;
use App\Controller\AbstractController;
use App\Dto\Category\CategoryDto;
use App\Dto\Category\CategoryQueryDto;
use App\Dto\Category\CategoryRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Category;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/categories', format: 'json')]
#[OA\Tag(name: 'Admin Category')]
class CategoryController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of categories',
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
                                ref: new Model(type: CategoryDto::class),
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
    public function list(#[MapQueryString] CategoryQueryDto $dto, GetAllCategoriesAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get category',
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
                            ref: new Model(type: CategoryDto::class),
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
    public function show(int $id, GetCategoryByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Category::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: '', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create category',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: CategoryRequestDto::class, groups: ['create'])),
            description: 'Category data.',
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
                            ref: new Model(type: CategoryDto::class),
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
            validationGroups: ['create']
        )] CategoryRequestDto $dto,
        CreateCategoryAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dto), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update category',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: CategoryRequestDto::class, groups: ['update'])),
            description: 'Category data.',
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
        )] CategoryRequestDto $dto,
        int $id,
        UpdateCategoryAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Category::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete category',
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
    public function delete(DeleteCategoryAction $action, int $id, #[MapQueryParameter] ?bool $force): JsonResponse
    {
        $this->existsValidate($id, Category::class);
        $action($id, $force);

        return $this->emptyResponse();
    }
}
