<?php

namespace App\Controller\Admin;

use App\Controller\AbstractController;
use App\Dto\Location\LocationDto;
use App\Dto\Location\LocationQueryDto;
use App\Dto\Location\LocationRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Location;
use App\Manager\LocationManager;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/locations', format: 'json')]
#[OA\Tag(name: 'Admin Location')]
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

    #[Route(path: "/{id<\d+>}", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update location',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: LocationRequestDto::class, groups: ['update'])
            ),
            description: "Location data.",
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
        LocationRequestDto $dto,
        int $id
    ): JsonResponse {
        $this->existsValidate($id, Location::class);
        $this->locationManager->update($id, $dto);

        return $this->emptyResponse();
    }
}
