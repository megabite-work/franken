<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\AttributeValue\CreateManyAttributeValuesAction;
use App\Action\AttributeValue\DeleteAttributeValueAction;
use App\Action\AttributeValue\GetAllAttributeValuesAction;
use App\Action\AttributeValue\GetAttributeValueByIdAction;
use App\Action\AttributeValue\UpdateAttributeValueAction;
use App\Controller\AbstractController;
use App\Dto\AttributeValue\AttributeValueDto;
use App\Dto\AttributeValue\AttributeValueQueryDto;
use App\Dto\AttributeValue\AttributeValueRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\AttributeValue;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/attribute-values', format: 'json')]
#[OA\Tag(name: 'Admin AttributeValue')]
class AttributeValueController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of attribute-values',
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
                                ref: new Model(type: AttributeValueDto::class),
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
    public function list(#[MapQueryString] AttributeValueQueryDto $dto, GetAllAttributeValuesAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get AttributeValue',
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
                            ref: new Model(type: AttributeValueDto::class),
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
    public function show(int $id, GetAttributeValueByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, AttributeValue::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: '', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create AttributeValue',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                type: 'array',
                items: new OA\Items(
                    ref: new Model(type: AttributeValueRequestDto::class, groups: ['create'])
                )
            ),
            description: 'AttributeValue data.',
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
                                ref: new Model(type: AttributeValueDto::class),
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
            type: AttributeValueRequestDto::class
        )] array $dtos,
        CreateManyAttributeValuesAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dtos), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update AttributeValue',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: AttributeValueRequestDto::class, groups: ['update'])),
            description: 'AttributeValue data.',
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
        )] AttributeValueRequestDto $dto,
        int $id,
        UpdateAttributeValueAction $action,
    ): JsonResponse {
        $this->existsValidate($id, AttributeValue::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete AttributeValue',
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
    public function delete(int $id, DeleteAttributeValueAction $action): JsonResponse
    {
        $this->existsValidate($id, AttributeValue::class);
        $action($id);

        return $this->emptyResponse();
    }
}
