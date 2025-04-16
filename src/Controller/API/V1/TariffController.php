<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\Tariff\TariffDto;
use App\Dto\Tariff\TariffQueryDto;
use App\Entity\Tariff;
use App\Manager\TariffManager;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: "/tariffs", format: 'json')]
#[OA\Tag(name: 'Tariff')]
class TariffController extends AbstractController
{
    public function __construct(
        private TariffManager $tariffManager,
        ValidatorInterface $validator
    ) {
        $this->validator = $validator;
    }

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
    #[Security(name: null)]
    public function list(#[MapQueryString] TariffQueryDto $dto): JsonResponse
    {
        return $this->indexResponse($this->tariffManager->list($dto));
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
    #[Security(name: null)]
    public function show(int $id): JsonResponse
    {
        $this->existsValidate($id, Tariff::class);

        return $this->successResponse($this->tariffManager->show($id));
    }

    #[Route(path: "/{id<\d+>}/buy", methods: ["POST"])]
    #[OA\Get(
        summary: 'Buy Tariff',
        responses: [
            new OA\Response(
                response: 200,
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
    public function buy(int $id): JsonResponse
    {
        $this->existsValidate($id, Tariff::class);
        $this->tariffManager->buy($id, $this->getUser());

        return $this->emptyResponse(Response::HTTP_OK);
    }
}
