<?php

declare(strict_types=1);

namespace App\Action\UserTransaction;

use App\Dto\UserTransaction\UserTransactionRequestDto;
use App\Entity\User;
use App\Service\Payment\PaymentFactory;
use Doctrine\ORM\EntityManagerInterface;

final class CreatePaymentLinkAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private PaymentFactory $paymentFactory,
        private CreateAndPersistUserTransactionAction $createAndPersistUserTransactionAction
    ) {}

    public function __invoke(int $id, UserTransactionRequestDto $dto, User $user): string
    {
        $userTransaction = $this->createAndPersistUserTransactionAction
            ->createAndPersistForProvider($user, $dto->amount);
        $this->em->flush();

        return $this->paymentFactory
            ->getPaymentProvider($dto->provider)
            ->getPaymentLink($userTransaction);
    }
}
