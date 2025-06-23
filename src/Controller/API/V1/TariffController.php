<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\Tariff\BuyTariffAction;
use App\Action\Tariff\GetAllTariffsAction;
use App\Action\Tariff\GetTariffByIdAction;
use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\Tariff\TariffDto;
use App\Dto\Tariff\TariffQueryDto;
use App\Entity\Tariff;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/tariffs', format: 'json')]
#[OA\Tag(name: 'Tariff')]
class TariffController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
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
    public function list(#[MapQueryString] TariffQueryDto $dto, GetAllTariffsAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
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
    public function show(int $id, GetTariffByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Tariff::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: "/{id<\d+>}/buy", methods: ['POST'])]
    #[OA\Get(
        summary: 'Buy Tariff',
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
    public function buy(int $id, BuyTariffAction $action): JsonResponse
    {
        $this->existsValidate($id, Tariff::class);
        $action($id, $this->getUser());

        return $this->emptyResponse();
    }
}
