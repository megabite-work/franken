<?php

namespace App\Controller\Admin;

use App\Action\UserTransaction\CreatePaymentLinkAction;
use App\Action\UserTransaction\GetAllUserTransactionsAction;
use App\Action\UserTransaction\GetUserTransactionByIdAction;
use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserTransaction\UserTransactionDto;
use App\Dto\UserTransaction\UserTransactionQueryDto;
use App\Dto\UserTransaction\UserTransactionRequestDto;
use App\Entity\UserTransaction;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/user-transactions', format: 'json')]
#[OA\Tag(name: 'User Transactions')]
class UserTransactionController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    #[OA\Get(
        summary: 'Get User transactions.',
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
                                ref: new Model(type: UserTransactionDto::class)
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
    public function list(#[MapQueryString] UserTransactionQueryDto $dto, GetAllUserTransactionsAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route('/{id<\d+>}', methods: ['GET'])]
    #[OA\Get(
        summary: 'Get user transaction.',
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
                            ref: new Model(type: UserTransactionDto::class),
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
    public function show(int $id, GetUserTransactionByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, UserTransaction::class);

        return $this->successResponse($action($id));
    }
}
