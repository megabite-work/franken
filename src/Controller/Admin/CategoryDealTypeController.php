<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\CategoryDealType\DeleteCategoryDealTypeAction;
use App\Action\CategoryDealType\GetAllCategoryDealTypesAction;
use App\Action\CategoryDealType\GetCategoryDealTypeByIdAction;
use App\Action\CategoryDealType\UpsertCategoryDealTypeAction;
use App\Controller\AbstractController;
use App\Dto\CategoryDealType\CategoryDealTypeDto;
use App\Dto\CategoryDealType\CategoryDealTypeQueryDto;
use App\Dto\CategoryDealType\CategoryDealTypeRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\CategoryDealType;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/deal-types', format: 'json')]
#[OA\Tag(name: 'Admin Category Deal Types')]
class CategoryDealTypeController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of category deal types',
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
                                ref: new Model(type: CategoryDealTypeDto::class),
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
    #[Security(name: null)]
    public function list(#[MapQueryString] CategoryDealTypeQueryDto $dto, GetAllCategoryDealTypesAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get category deal type',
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
                            ref: new Model(type: CategoryDealTypeDto::class),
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
    #[Security(name: null)]
    public function show(int $id, GetCategoryDealTypeByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, CategoryDealType::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: '', methods: ['POST'])]
    #[OA\Post(
        summary: 'Upsert category deal type',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(
                    type: CategoryDealTypeRequestDto::class,
                    groups: ['upsert']
                )
            ),
            required: true
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    ref: new Model(type: CategoryDealTypeDto::class),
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
    public function upsert(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['upsert']],
            validationGroups: ['upsert']
        )] CategoryDealTypeRequestDto $dto,
        UpsertCategoryDealTypeAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete category deal type',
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
    public function delete(int $id, DeleteCategoryDealTypeAction $action): JsonResponse
    {
        $this->existsValidate($id, CategoryDealType::class);
        $action($id);

        return $this->emptyResponse();
    }
}
