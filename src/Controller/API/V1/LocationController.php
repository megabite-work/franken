<?php

namespace App\Controller\API\V1;

use App\Action\Location\GetAllLocationsAction;
use App\Controller\AbstractController;
use App\Dto\Location\LocationDto;
use App\Dto\Location\LocationQueryDto;
use App\Dto\Response\ErrorResponse;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/locations', format: 'json')]
#[OA\Tag(name: 'Location')]
final class LocationController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of locations',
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
                                ref: new Model(type: LocationDto::class),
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
    public function list(#[MapQueryString] LocationQueryDto $dto, GetAllLocationsAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }
}
