<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\CurrencyRate\ExchangeAction;
use App\Action\CurrencyRate\GetAllCurrencyRatesAction;
use App\Controller\AbstractController;
use App\Dto\CurrencyRate\CurrencyRateDto;
use App\Dto\CurrencyRate\ExchangeDto;
use App\Dto\Response\ErrorResponse;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/currency-rates', format: 'json')]
#[OA\Tag(name: 'Currency Rates')]
class CurrencyRateController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of currency rates',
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
                                ref: new Model(type: CurrencyRateDto::class),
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

    public function list(GetAllCurrencyRatesAction $action): JsonResponse
    {
        return $this->indexResponse($action());
    }

    #[Route(path: '/exchange', methods: ['POST'])]
    #[OA\Post(
        summary: 'Exchange of currency',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ExchangeDto::class)
            ),
            description: 'Exchange data.',
            required: true
        ),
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
                            ref: new Model(type: ExchangeDto::class)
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
    public function exchange(#[MapRequestPayload] ExchangeDto $dto, ExchangeAction $action): JsonResponse
    {
        return $this->successResponse($action($dto));
    }
}
