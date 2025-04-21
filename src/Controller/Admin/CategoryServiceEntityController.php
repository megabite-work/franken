<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AbstractController;
use App\Dto\CategoryServiceEntity\CategoryServiceEntityDto;
use App\Dto\CategoryServiceEntity\CategoryServiceEntityQueryDto;
use App\Dto\CategoryServiceEntity\CategoryServiceEntityRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\CategoryServiceEntity;
use App\Manager\CategoryServiceEntityManager;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: "/category-services", format: 'json')]
#[OA\Tag(name: 'Admin Category Service')]
class CategoryServiceEntityController extends AbstractController
{
    public function __construct(
        private CategoryServiceEntityManager $categoryServiceEntityManager,
        ValidatorInterface $validator
    ) {
        $this->validator = $validator;
    }

    #[Route(path: "", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of category services',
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
                                ref: new Model(type: CategoryServiceEntityDto::class),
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
    public function list(#[MapQueryString] CategoryServiceEntityQueryDto $dto): JsonResponse
    {
        return $this->indexResponse($this->categoryServiceEntityManager->list($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get category service',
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
                            ref: new Model(type: CategoryServiceEntityDto::class),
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
    public function show(int $id): JsonResponse
    {
        $this->existsValidate($id, CategoryServiceEntity::class);

        return $this->successResponse($this->categoryServiceEntityManager->show($id));
    }

    #[Route(path: "", methods: ["POST"])]
    #[OA\Post(
        summary: 'Create or update category service',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(
                    type: CategoryServiceEntityRequestDto::class,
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
                    ref: new Model(type: CategoryServiceEntityDto::class),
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
        )] CategoryServiceEntityRequestDto $dto
    ): JsonResponse {
        return $this->successResponse($this->categoryServiceEntityManager->upsert($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ["DELETE"])]
    #[OA\Delete(
        summary: 'Delete category service',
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
    public function delete(int $id): JsonResponse
    {
        $this->existsValidate($id, CategoryServiceEntity::class);
        $this->categoryServiceEntityManager->delete($id);

        return $this->emptyResponse();
    }
}
