<?php

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserTransaction\UserTransactionDto;
use App\Dto\UserTransaction\UserTransactionQueryDto;
use App\Dto\UserTransaction\UserTransactionRequestDto;
use App\Entity\UserTransaction;
use App\Manager\UserTransactionManager;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/user-transactions', format: 'json')]
#[OA\Tag(name: 'User transactions')]
class UserTransactionController extends AbstractController
{
    public function __construct(
        private UserTransactionManager $userTransactionManager,
        private EntityManagerInterface $em,
        ValidatorInterface $validator
    ) {
        $this->validator = $validator;
    }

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
    public function list(#[MapQueryString] UserTransactionQueryDto $dto): JsonResponse
    {
        $userTransactions = $this->userTransactionManager->list($dto);

        return $this->successResponse($userTransactions);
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
    public function show(int $id)
    {
        $this->existsValidate($id, UserTransaction::class);

        return $this->successResponse($this->userTransactionManager->show($id));
    }

    #[Route('/payment-link', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create payment link with user transaction.',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: UserTransactionRequestDto::class, groups: ['payment_link'])),
            description: "User transaction data.",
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
                                )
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
    public function createPaymentLink(int $id, #[MapRequestPayload] UserTransactionRequestDto $dto): JsonResponse
    {
        $this->existsValidate($id, UserTransaction::class);
        $paymentLink = $this->userTransactionManager
            ->createPaymentLink($id, $dto, $this->getUser());

        return $this->successResponse(compact('paymentLink'));
    }
}
