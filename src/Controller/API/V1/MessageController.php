<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\Message\GetAllMessagesAction;
use App\Action\Message\GetMessageByIdAction;
use App\Controller\AbstractController;
use App\Dto\Message\MessageDto;
use App\Dto\Message\MessageQueryDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Message;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/messages", format: 'json')]
#[OA\Tag(name: 'Message')]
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
    #[Security(name: null)]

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
    #[Security(name: null)]
    public function show(int $id, GetMessageByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Message::class);

        return $this->successResponse($action($id));
    }
}
