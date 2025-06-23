<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\Banner\GetAllBannerAction;
use App\Controller\AbstractController;
use App\Dto\Banner\BannerDto;
use App\Dto\Banner\BannerQueryDto;
use App\Dto\Response\ErrorResponse;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/banners', format: 'json')]
#[OA\Tag(name: 'Banner')]
class BannerController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of banners',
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
                                ref: new Model(type: BannerDto::class),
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
    public function list(#[MapQueryString] BannerQueryDto $dto, GetAllBannerAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }
}
