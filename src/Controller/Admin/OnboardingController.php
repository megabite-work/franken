<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\Onboarding\CreateOnboardingAction;
use App\Action\Onboarding\DeleteOnboardingAction;
use App\Action\Onboarding\GetAllOnboardingsAction;
use App\Action\Onboarding\GetOnboardingByIdAction;
use App\Action\Onboarding\UpdateOnboardingAction;
use App\Controller\AbstractController;
use App\Dto\Onboarding\OnboardingDto;
use App\Dto\Onboarding\OnboardingRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Onboarding;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/onboarding', format: 'json')]
#[OA\Tag(name: 'Admin Onboarding')]
class OnboardingController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of Onboardings',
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
                                ref: new Model(type: OnboardingDto::class),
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
    public function list(GetAllOnboardingsAction $action): JsonResponse
    {
        return $this->indexResponse($action());
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get Onboarding',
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
                            ref: new Model(type: OnboardingDto::class),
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
    public function show(int $id, GetOnboardingByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Onboarding::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: '', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create Onboarding',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: OnboardingRequestDto::class, groups: ['create'])
            ),
            description: 'Onboarding data.',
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
                            ref: new Model(type: OnboardingDto::class),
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
        )] OnboardingRequestDto $dto,
        CreateOnboardingAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dto), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update Onboarding',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: OnboardingRequestDto::class, groups: ['update'])
            ),
            description: 'Onboarding data.',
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
        OnboardingRequestDto $dto,
        int $id,
        UpdateOnboardingAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Onboarding::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete Onboarding',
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
    public function delete(int $id, DeleteOnboardingAction $action): JsonResponse
    {
        $this->existsValidate($id, Onboarding::class);
        $action($id);

        return $this->emptyResponse();
    }
}
