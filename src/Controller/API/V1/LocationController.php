<?php

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Dto\Location\LocationDto;
use App\Dto\Location\LocationQueryDto;
use App\Dto\Response\ErrorResponse;
use App\Manager\LocationManager;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/locations', format: 'json')]
#[OA\Tag(name: 'Location')]
final class LocationController extends AbstractController
{
    public function __construct(
        private LocationManager $locationManager,
        ValidatorInterface $validator
    ) {
        $this->validator = $validator;
    }

    #[Route(path: "", methods: ["GET"])]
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
    public function list(#[MapQueryString] LocationQueryDto $dto): JsonResponse
    {
        return $this->indexResponse($this->locationManager->list($dto));
    }
}
