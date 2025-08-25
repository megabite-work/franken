<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\AttributeCategoryDealType\DeleteAttributeCategoryDealTypeAction;
use App\Action\AttributeCategoryDealType\GetAllAttributeCategoryDealTypesForAdminAction;
use App\Action\AttributeCategoryDealType\GetAttributeCategoryDealTypeByIdForAdminAction;
use App\Action\AttributeCategoryDealType\UpsertAttributeCategoryDealTypeValueAction;
use App\Controller\AbstractController;
use App\Dto\AttributeCategoryDealType\AttributeCategoryDealTypeForAdminDashboardDto;
use App\Dto\AttributeCategoryDealType\AttributeCategoryDealTypeQueryDto;
use App\Dto\AttributeCategoryDealType\UpsertAttributeCategoryDealTypeValueDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\AttributeCategoryDealType;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/attributes', format: 'json')]
#[OA\Tag(name: 'Admin Attribute')]
class AttributeController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of parametres',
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
                                ref: new Model(type: AttributeCategoryDealTypeForAdminDashboardDto::class),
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
    public function list(#[MapQueryString] AttributeCategoryDealTypeQueryDto $dto, GetAllAttributeCategoryDealTypesForAdminAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get Parametr',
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
                            ref: new Model(type: AttributeCategoryDealTypeForAdminDashboardDto::class),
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
    public function show(int $id, GetAttributeCategoryDealTypeByIdForAdminAction $action): JsonResponse
    {
        $this->existsValidate($id, AttributeCategoryDealType::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: "/{id<\d+>}", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Upsert Parametr',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: UpsertAttributeCategoryDealTypeValueDto::class, groups: ['upsert'])),
            description: 'Parametr data.',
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
    public function upsert(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['upsert']],
            validationGroups: ['upsert']
        )] UpsertAttributeCategoryDealTypeValueDto $dto,
        int $id,
        UpsertAttributeCategoryDealTypeValueAction $action,
    ): JsonResponse {
        $this->existsValidate($id, AttributeCategoryDealType::class);
        $action($id, $dto);
        $this->addFlash('success', 'Parametr updated');

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete Parametr',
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
    public function delete(int $id, DeleteAttributeCategoryDealTypeAction $action): JsonResponse
    {
        $this->existsValidate($id, AttributeCategoryDealType::class);
        $action($id);
        $this->addFlash('success', 'Parametr deleted');

        return $this->emptyResponse();
    }
}
