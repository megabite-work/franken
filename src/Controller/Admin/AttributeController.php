<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\Attribute\CreateManyAttributesAction;
use App\Action\Attribute\DeleteAttributeAction;
use App\Action\Attribute\GetAllAttributesForAdminAction;
use App\Action\Attribute\GetAttributeByIdAction;
use App\Action\Attribute\UpdateAttributeAction;
use App\Controller\AbstractController;
use App\Dto\Attribute\AttributeCategoryDealTypeForAdminDashboardDto;
use App\Dto\Attribute\AttributeDto;
use App\Dto\Attribute\AttributeQueryDto;
use App\Dto\Attribute\AttributeRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Attribute;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/attributes', format: 'json')]
#[OA\Tag(name: 'Admin Attribute')]
class AttributeController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of attributes',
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
                                ref: new Model(type: AttributeCategoryDealTypeForAdminDashboardDto::class),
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
    public function list(#[MapQueryString] AttributeQueryDto $dto, GetAllAttributesForAdminAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get Attribute',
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
                            ref: new Model(type: AttributeDto::class),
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
    public function show(int $id, GetAttributeByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Attribute::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: '', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create Attribute',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                type: 'array',
                items: new OA\Items(
                    ref: new Model(type: AttributeRequestDto::class, groups: ['create'])
                )
            ),
            description: 'Attribute data.',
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
                            type: 'array',
                            items: new OA\Items(
                                ref: new Model(type: AttributeDto::class),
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
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
            type: AttributeRequestDto::class,
        )] array $dtos,
        CreateManyAttributesAction $action,
    ): JsonResponse {
        $this->addFlash('success', 'Attribute created');

        return $this->successResponse($action($dtos), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update Attribute',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: AttributeRequestDto::class, groups: ['update'])),
            description: 'Attribute data.',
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
        )] AttributeRequestDto $dto,
        int $id,
        UpdateAttributeAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Attribute::class);
        $action($id, $dto);
        $this->addFlash('success', 'Attribute updated');

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete Attribute',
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
    public function delete(int $id, DeleteAttributeAction $action): JsonResponse
    {
        $this->existsValidate($id, Attribute::class);
        $action($id);
        $this->addFlash('success', 'Attribute deleted');

        return $this->emptyResponse();
    }
}
