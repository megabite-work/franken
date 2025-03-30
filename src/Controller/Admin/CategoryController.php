<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AbstractController;
use App\Dto\Category\CategoryDto;
use App\Dto\Category\CategoryQueryDto;
use App\Dto\Category\CategoryRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Service\CategoryService;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: "/categories", format: 'json')]
#[OA\Tag(name: 'Dashboard Category')]
class CategoryController extends AbstractController
{
    public function __construct(
        private CategoryService $categoryService,
        private EntityManagerInterface $em,
        ValidatorInterface $validator
    ) {
        $this->validator = $validator;
    }

    #[Route(path: "", methods: ["GET"])]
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
    public function list(#[MapQueryString] CategoryQueryDto $dto): JsonResponse
    {
        return $this->indexResponse($this->categoryService->list($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ["GET"])]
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
        $this->existsValidate($id, 'App\Entity\Category');

        return $this->successResponse($this->categoryService->show($id));
    }

    #[Route(path: "", methods: ["POST"])]
    #[OA\Post(
        summary: 'Create category',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: CategoryRequestDto::class, groups: ['create'])),
            description: "Category data.",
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
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create']
        )] CategoryRequestDto $dto
    ): JsonResponse {
        $this->categoryService->create($dto);
        $this->em->flush();

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update category',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: CategoryRequestDto::class, groups: ['update'])),
            description: "Category data.",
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
        int $id
    ): JsonResponse {
        $this->existsValidate($id, 'App\Entity\Category');
        $this->categoryService->update($id, $dto);
        $this->em->flush();

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["DELETE"])]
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
    public function delete(int $id, #[MapQueryParameter] ?bool $force): JsonResponse
    {
        $this->existsValidate($id, 'App\Entity\Category');
        $this->categoryService->delete($id, $force);
        $this->em->flush();

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}/restore", methods: ["PATCH"])]
    #[OA\Delete(
        summary: 'Restore soft deleted category',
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
    public function restore(int $id, #[MapQueryParameter(name: 'with_children')] ?bool $withChildren): JsonResponse
    {
        $this->em->getFilters()->disable('softdeleteable');
        $this->existsValidate($id, 'App\Entity\Category');
        $this->categoryService->restore($id, $withChildren);
        $this->em->flush();

        return $this->emptyResponse();
    }
}
