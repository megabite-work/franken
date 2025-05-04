<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\CategoryService\GetCategoryAndMainServicesAction;
use App\Action\Onboarding\GetAllOnboardingsAction;
use App\Controller\AbstractController;
use App\Dto\CategoryServiceEntity\CategoryServiceEntityDto;
use App\Dto\Onboarding\OnboardingDto;
use App\Dto\Response\ErrorResponse;
use App\Manager\CategoryServiceEntityManager;
use App\Manager\OnboardingManager;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/main", format: 'json')]
#[OA\Tag(name: 'Home Page')]
#[Security(name: null)]
class MainController extends AbstractController
{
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
    public function main(GetCategoryAndMainServicesAction $action): JsonResponse
    {
        return $this->indexResponse($action());
    }

    #[Route('/languages', methods: ['GET'])]
    #[OA\Get(
        summary: 'Get languages',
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
                                type: 'object',
                            ),
                            example: [
                                ['code' => 'uz', 'name' => "O'zbekcha"],
                                ['code' => 'ru', 'name' => "Русский"],
                                ['code' => 'uzc', 'name' => "Узбекча"],
                            ]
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
    public function languages(): JsonResponse
    {
        $languages = [
            ['code' => 'uz', 'name' => "O'zbekcha"],
            ['code' => 'ru', 'name' => "Русский"],
            ['code' => 'uzc', 'name' => "Узбекча"],
        ];

        return $this->successResponse($languages);
    }

    #[Route('/onboarding', methods: ['GET'])]
    #[OA\Get(
        summary: 'Get onboarding',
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
                                type: 'object',
                                ref: new Model(type: OnboardingDto::class),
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
    public function list(GetAllOnboardingsAction $action): JsonResponse
    {
        return $this->indexResponse($action());
    }
}
