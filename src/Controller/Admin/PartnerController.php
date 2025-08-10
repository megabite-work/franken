<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\Partner\CreatePartnerAction;
use App\Action\Partner\DeletePartnerAction;
use App\Action\Partner\GetAllPartnerServiceRequestItemsAction;
use App\Action\Partner\GetAllPartnersAction;
use App\Action\Partner\GetPartnerByIdAction;
use App\Action\Partner\UpdatePartnerAction;
use App\Controller\AbstractController;
use App\Dto\Partner\PartnerDto;
use App\Dto\Partner\PartnerQueryDto;
use App\Dto\Partner\PartnerRequestDto;
use App\Dto\Partner\PartnerServiceRequestItemDto;
use App\Dto\Partner\PartnerServiceRequestItemListDto;
use App\Dto\Partner\PartnerServiceRequestItemQueryDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Partner;
use App\Entity\User;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/partners', format: 'json')]
#[OA\Tag(name: 'Admin Partner')]
#[IsGranted('ROLE_ADMIN')]
class PartnerController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of partners',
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
                                ref: new Model(type: PartnerDto::class),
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
    public function list(#[MapQueryString] PartnerQueryDto $dto, GetAllPartnersAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get partner',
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
                            ref: new Model(type: PartnerDto::class),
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
    public function show(int $id, GetPartnerByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Partner::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: "/{id<\d+>}/service-request-items", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get partner service request items',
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
                                ref: new Model(type: PartnerServiceRequestItemListDto::class),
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
    public function getPartnerServiceRequestItems(int $id, GetAllPartnerServiceRequestItemsAction $action, #[MapQueryString] PartnerServiceRequestItemQueryDto $dto): JsonResponse
    {
        $this->existsValidate($id, Partner::class);

        return $this->successResponse($action($id, $dto));
    }

    #[Route(path: '', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create Partner',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: PartnerRequestDto::class, groups: ['create'])
            ),
            description: 'Partner data.',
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
                            ref: new Model(type: PartnerDto::class),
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
        )] PartnerRequestDto $dto,
        CreatePartnerAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dto), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update Service',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: PartnerRequestDto::class, groups: ['update'])
            ),
            description: 'Service data.',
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
        PartnerRequestDto $dto,
        int $id,
        UpdatePartnerAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Partner::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete Service',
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
    public function delete(int $id, DeletePartnerAction $action): JsonResponse
    {
        $this->existsValidate($id, Partner::class);
        $action($id);

        return $this->emptyResponse();
    }
}
