<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\Attribute\GetAllAttributesAction;
use App\Action\Attribute\GetAttributeByIdAction;
use App\Controller\AbstractController;
use App\Dto\Attribute\AttributeCategoryDealTypeDto;
use App\Dto\Attribute\AttributeDto;
use App\Dto\Attribute\AttributeQueryDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Attribute;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/attributes', format: 'json')]
#[OA\Tag(name: 'Attribute')]
#[Security(name: null)]
class AttributeController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of attributes',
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
                                ref: new Model(type: AttributeCategoryDealTypeDto::class),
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
    public function list(#[MapQueryString] AttributeQueryDto $dto, GetAllAttributesAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get Attribute',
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
                            ref: new Model(type: AttributeDto::class),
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
    public function show(int $id, GetAttributeByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Attribute::class);

        return $this->successResponse($action($id));
    }
}
