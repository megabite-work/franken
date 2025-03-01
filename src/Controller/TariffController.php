<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\Tariff\TariffDto;
use App\Dto\Tariff\TariffQueryDto;
use App\Dto\Tariff\TariffRequestDto;
use App\Service\TariffService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/api/tariffs", format: 'json')]
#[OA\Tag(name: 'Tariff')]
class TariffController extends AbstractController
{
    public function __construct(
        private TariffService $tariffService
    ) {}

    #[Route(path: "", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of tariffs',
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
                                ref: new Model(type: TariffDto::class),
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
    public function list(#[MapQueryString] TariffQueryDto $dto): JsonResponse
    {
        return $this->indexResponse($this->tariffService->list($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get Tariff',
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
                            ref: new Model(type: TariffDto::class),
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
        $this->existsValidate($id, 'App\Entity\Tariff');

        return $this->successResponse($this->tariffService->show($id));
    }

    #[Route(path: "", methods: ["POST"])]
    #[OA\Post(
        summary: 'Create Tariff',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: TariffRequestDto::class, groups: ['create'])
            ),
            description: "Tariff data.",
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
        )] TariffRequestDto $dto
    ): JsonResponse {
        $this->tariffService->create($dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update Tariff',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: TariffRequestDto::class, groups: ['update'])
            ),
            description: "Tariff data.",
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
        TariffRequestDto $dto,
        int $id
    ): JsonResponse {
        $this->existsValidate($id, 'App\Entity\Tariff');
        $this->tariffService->update($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["DELETE"])]
    #[OA\Delete(
        summary: 'Delete Tariff',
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
        $this->existsValidate($id, 'App\Entity\Tariff');
        $this->tariffService->delete($id);

        return $this->emptyResponse();
    }
}
