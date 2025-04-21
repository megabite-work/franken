<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Dto\CategoryServiceEntity\CategoryServiceEntityDto;
use App\Dto\Response\ErrorResponse;
use App\Manager\CategoryServiceEntityManager;
use App\Manager\ServiceManager;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/main", format: 'json')]
#[OA\Tag(name: 'Home Page')]
class MainController extends AbstractController
{
    public function __construct(
        private ServiceManager $serviceManager,
    ) {}

    #[Route(path: "", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get main page',
        description: 'Get main page',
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
                            ref: new Model(type: CategoryServiceEntityDto::class),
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
    public function main(CategoryServiceEntityManager $categoryServiceEntityManager): JsonResponse
    {
        return $this->indexResponse($categoryServiceEntityManager->getMainServices());
    }
}
