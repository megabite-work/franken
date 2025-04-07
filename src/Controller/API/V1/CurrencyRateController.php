<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Dto\CurrencyRate\CurrencyRateDto;
use App\Dto\Response\ErrorResponse;
use App\Service\CurrencyRateService;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/currency-rates", format: 'json')]
#[OA\Tag(name: 'Currency Rates')]
class CurrencyRateController extends AbstractController
{
    public function __construct(
        private CurrencyRateService $currencyRateService,
    ) {}

    #[Route(path: "", methods: ["GET"])]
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
    public function list(): JsonResponse
    {
        return $this->indexResponse($this->currencyRateService->list());
    }
}
