<?php

namespace App\Controller\Admin;

use App\Action\Location\GetAllLocationWithChldrensAction;
use App\Action\Location\GetAllLocationsAction;
use App\Action\Location\UpdateLocationAction;
use App\Controller\AbstractController;
use App\Dto\Location\LocationDto;
use App\Dto\Location\LocationQueryDto;
use App\Dto\Location\LocationRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Location;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/locations', format: 'json')]
#[OA\Tag(name: 'Admin Location')]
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
    public function list(#[MapQueryString] LocationQueryDto $dto, GetAllLocationWithChldrensAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update location',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: LocationRequestDto::class, groups: ['update'])
            ),
            description: 'Location data.',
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
        int $id,
        UpdateLocationAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Location::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }
}
