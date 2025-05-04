<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\ServiceEntity\GetAllServiceEntitiesAction;
use App\Action\ServiceEntity\GetServiceEntityByIdAction;
use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\Service\ServiceDto;
use App\Dto\Service\ServiceQueryDto;
use App\Entity\Service;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/services", format: 'json')]
#[OA\Tag(name: 'Service')]
class ServiceController extends AbstractController
{
    #[Route(path: "", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of services',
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
                                ref: new Model(type: ServiceDto::class),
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
    public function list(#[MapQueryString] ServiceQueryDto $dto, GetAllServiceEntitiesAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get Service',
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
                            ref: new Model(type: ServiceDto::class),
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
    public function show(int $id, GetServiceEntityByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Service::class);

        return $this->successResponse($action($id));
    }
}
