<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\Tariff\CreateTariffAction;
use App\Action\Tariff\DeleteTariffAction;
use App\Action\Tariff\GetAllTariffsAction;
use App\Action\Tariff\GetTariffByIdAction;
use App\Action\Tariff\UpdateTariffAction;
use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\Tariff\TariffDto;
use App\Dto\Tariff\TariffQueryDto;
use App\Dto\Tariff\TariffRequestDto;
use App\Entity\Tariff;
use App\Manager\TariffManager;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: "/tariffs", format: 'json')]
#[OA\Tag(name: 'Admin Tariff')]
class TariffController extends AbstractController
{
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
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function list(#[MapQueryString] TariffQueryDto $dto, GetAllTariffsAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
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
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function show(int $id, GetTariffByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Tariff::class);

        return $this->successResponse($action($id));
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
                response: 201,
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
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
        )] TariffRequestDto $dto,
        CreateTariffAction $action
    ): JsonResponse {
        return $this->successResponse($action($dto), Response::HTTP_CREATED);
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
        TariffRequestDto $dto,
        int $id,
        UpdateTariffAction $action
    ): JsonResponse {
        $this->existsValidate($id, Tariff::class);
        $action($id, $dto);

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
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function delete(int $id, DeleteTariffAction $action): JsonResponse
    {
        $this->existsValidate($id, Tariff::class);
        $action($id);

        return $this->emptyResponse();
    }
}
