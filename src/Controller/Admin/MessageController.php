<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\Message\CreateMessageAction;
use App\Action\Message\DeleteMessageAction;
use App\Action\Message\GetAllMessagesAction;
use App\Action\Message\GetMessageByIdAction;
use App\Action\Message\UpdateMessageAction;
use App\Controller\AbstractController;
use App\Dto\Message\MessageDto;
use App\Dto\Message\MessageQueryDto;
use App\Dto\Message\MessageRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Message;
use App\Manager\MessageManager;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: "/messages", format: 'json')]
#[OA\Tag(name: 'Admin Message')]
class MessageController extends AbstractController
{
    #[Route(path: "", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of messages',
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
                                ref: new Model(type: MessageDto::class),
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
    public function list(#[MapQueryString] MessageQueryDto $dto, GetAllMessagesAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get Message',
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
                            ref: new Model(type: MessageDto::class),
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
    public function show(int $id, GetMessageByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Message::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: "", methods: ["POST"])]
    #[OA\Post(
        summary: 'Create Message',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: MessageRequestDto::class, groups: ['create'])
            ),
            description: "Message data.",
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
                            ref: new Model(type: MessageDto::class),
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
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
        )] MessageRequestDto $dto,
        CreateMessageAction $action
    ): JsonResponse {
        return $this->successResponse($action($dto), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update Message',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: MessageRequestDto::class, groups: ['update'])
            ),
            description: "Message data.",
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
        MessageRequestDto $dto,
        int $id,
        UpdateMessageAction $action
    ): JsonResponse {
        $this->existsValidate($id, Message::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["DELETE"])]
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
    public function delete(int $id, DeleteMessageAction $action): JsonResponse
    {
        $this->existsValidate($id, Message::class);
        $action($id);

        return $this->emptyResponse();
    }
}
