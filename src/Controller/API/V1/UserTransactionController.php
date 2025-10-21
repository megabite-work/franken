<?php

namespace App\Controller\API\V1;

use App\Action\UserTransaction\CreatePaymentLinkAction;
use App\Action\UserTransaction\GetAllUserTransactionsAction;
use App\Action\UserTransaction\GetUserTransactionByIdAction;
use App\Action\UserTransaction\GetUserTransactionSummaryForClientAction;
use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserTransaction\UserTransactionDto;
use App\Dto\UserTransaction\UserTransactionQueryDto;
use App\Dto\UserTransaction\UserTransactionRequestDto;
use App\Dto\UserTransaction\UserTransactionSummaryDto;
use App\Entity\User;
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

    #[Route('/{id<\d+>}/summary', methods: ['GET'])]
    #[OA\Get(
        summary: 'Get user transaction summary.',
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
                            ref: new Model(type: UserTransactionSummaryDto::class),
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
    public function summary(int $id, GetUserTransactionSummaryForClientAction $action): JsonResponse
    {
        $this->existsValidate($id, User::class);

        return $this->successResponse($action($id));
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

    #[Route('/payment-link', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create payment link with user transaction.',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: UserTransactionRequestDto::class, groups: ['payment_link'])),
            description: 'User transaction data.',
            required: true
        ),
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
                            properties: [
                                new OA\Property(
                                    property: 'payment_link',
                                    type: 'string',
                                    example: 'https://example.com/payment-link',
                                    description: 'Payment link for the transaction.',
                                ),
                            ]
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
    public function createPaymentLink(
        #[MapRequestPayload] UserTransactionRequestDto $dto,
        CreatePaymentLinkAction $action,
    ): JsonResponse {
        return $this->successResponse(['payment_link' => $action($dto, $this->getUser())]);
    }
}
