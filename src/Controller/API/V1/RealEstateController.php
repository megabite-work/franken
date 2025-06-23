<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\RealEstate\GetAllRealEstatesByUserAction;
use App\Action\RealEstate\GetRealEstateByIdAction;
use App\Controller\AbstractController;
use App\Dto\RealEstate\RealEstateDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\RealEstate;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/real-estates', format: 'json')]
#[OA\Tag(name: 'Real Estate')]
class RealEstateController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of real estates',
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
                                ref: new Model(type: RealEstateDto::class),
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
    public function list(GetAllRealEstatesByUserAction $action): JsonResponse
    {
        return $this->indexResponse($action($this->getUser()));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get real estate',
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
                            ref: new Model(type: RealEstateDto::class),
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
    public function show(int $id, GetRealEstateByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, RealEstate::class);

        return $this->successResponse($action($id, $this->getUser()));
    }
}
