<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\Suggestion\CreateSuggestionAction;
use App\Action\Suggestion\DeleteSuggestionAction;
use App\Action\Suggestion\GetAllSuggestionsAction;
use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\Suggestion\SuggestionDto;
use App\Dto\Suggestion\SuggestionQueryDto;
use App\Dto\Suggestion\SuggestionRequestDto;
use App\Entity\Suggestion;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/suggestions', format: 'json')]
#[OA\Tag(name: 'Suggestions')]
class SuggestionController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of suggestions',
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
                                ref: new Model(type: SuggestionDto::class),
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
    public function list(#[MapQueryString] SuggestionQueryDto $dto, GetAllSuggestionsAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto, $this->getUser()));
    }

    #[Route(path: '', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create Suggestion',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: SuggestionRequestDto::class, groups: ['create'])
            ),
            description: 'Suggestion data.',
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
                            ref: new Model(type: SuggestionDto::class),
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
        )] SuggestionRequestDto $dto,
        CreateSuggestionAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dto, $this->getUser()), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete Message',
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
    public function delete(int $id, DeleteSuggestionAction $action): JsonResponse
    {
        $this->existsValidate($id, Suggestion::class);
        $action($id);

        return $this->emptyResponse();
    }
}
