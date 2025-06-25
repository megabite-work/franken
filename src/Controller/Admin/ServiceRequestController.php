<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\ServiceRequest\CreateServiceRequestAction;
use App\Action\ServiceRequest\DeleteServiceRequestAction;
use App\Action\ServiceRequest\GetAllServiceRequestsAction;
use App\Action\ServiceRequest\GetServiceRequestByIdAction;
use App\Action\ServiceRequest\UpdateServiceRequestItemAction;
use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\ServiceRequest\ServiceRequestCreateDto;
use App\Dto\ServiceRequest\ServiceRequestDto;
use App\Dto\ServiceRequest\ServiceRequestItemUpdateDto;
use App\Dto\ServiceRequest\ServiceRequestQueryDto;
use App\Entity\AbstractUser;
use App\Entity\ServiceRequest;
use App\Entity\ServiceRequestItem;
use App\Entity\User;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/service-requests', format: 'json')]
#[OA\Tag(name: 'Admin Service Request')]
class ServiceRequestController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of service requests',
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
                                ref: new Model(type: ServiceRequestDto::class),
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
    public function list(#[MapQueryString] ServiceRequestQueryDto $dto, GetAllServiceRequestsAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get Service Request',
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
                            ref: new Model(type: ServiceRequestDto::class),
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
    public function show(int $id, GetServiceRequestByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, ServiceRequest::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: '', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create Service Request',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ServiceRequestDto::class, groups: ['create'])
            ),
            description: 'Service request data.',
            required: true
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            ref: new Model(type: ServiceRequestDto::class),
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
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
        )] ServiceRequestCreateDto $dto,
        CreateServiceRequestAction $action,
    ): JsonResponse {
        /**
         * @var User $user
         */
        $user = $this->getUser();

        return $this->successResponse($action($dto, $user), Response::HTTP_CREATED);
    }

    #[Route(path: "/{service_request_item_id<\d+>}", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update Service Request',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ServiceRequestItemUpdateDto::class, groups: ['update'])
            ),
            description: 'Service request item data.',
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
        ServiceRequestItemUpdateDto $dto,
        int $serviceRequestItemId,
        UpdateServiceRequestItemAction $action,
    ): JsonResponse {
        $this->existsValidate($serviceRequestItemId, ServiceRequestItem::class);
        /**
         * @var AbstractUser $user
         */
        $user = $this->getUser();
        $action($serviceRequestItemId, $dto, $user);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete Service Request',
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
    public function delete(int $id, DeleteServiceRequestAction $action): JsonResponse
    {
        $this->existsValidate($id, ServiceRequest::class);
        $action($id);

        return $this->emptyResponse();
    }
}
