<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\UserTransaction\UserTransactionDto;
use App\Dto\UserTransaction\UserTransactionQueryDto;
use App\Dto\UserTransaction\UserTransactionRequestDto;
use App\Entity\User;
use App\Entity\UserTransaction;
use App\Service\Payment\PaymentFactory;
use Doctrine\ORM\EntityManagerInterface;

final class UserTransactionManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private PaymentFactory $paymentFactory,
    ) {}

    private function createAndPersist(User $user, string $type, float $amount, string $why, ?string $source = null, ?string $status = null): UserTransaction
    {
        $userTransaction = new UserTransaction($user, $type, $amount, $why, $source, $status);
        $this->em->persist($userTransaction);

        return $userTransaction;
    }

    public function createAndPersistForService(User $user, float $amount, int $source): UserTransaction
    {
        return $this->createAndPersist(
            $user,
            UserTransaction::OUTPUT,
            $amount,
            UserTransaction::FOR_SERVICE,
            (string) $source,
            UserTransaction::STATUS_SUCCESS
        );
    }

    public function createAndPersistForAnnouncement(User $user, float $amount, string $why, int $source): UserTransaction
    {
        return $this->createAndPersist(
            $user,
            UserTransaction::OUTPUT,
            $amount,
            $why,
            (string) $source,
            UserTransaction::STATUS_SUCCESS
        );
    }

    public function createAndPersistForTariff(User $user, float $amount, int $source): UserTransaction
    {
        return $this->createAndPersist(
            $user,
            UserTransaction::OUTPUT,
            $amount,
            UserTransaction::FOR_TARIFF,
            (string) $source,
            UserTransaction::STATUS_SUCCESS
        );
    }

    public function createAndPersistForProvider(User $user, float $amount): UserTransaction
    {
        return $this->createAndPersist(
            $user,
            UserTransaction::INPUT,
            $amount,
            UserTransaction::WITH_CARD,
        );
    }

    public function list(UserTransactionQueryDto $dto): array
    {
        return array_map(
            fn(UserTransaction $userTransaction) => UserTransactionDto::fromEntity($userTransaction),
            $this->em->getRepository(UserTransaction::class)->findByQueryDto($dto)
        );
    }

    public function show(int $id): UserTransactionDto
    {
        return UserTransactionDto::fromEntity(
            $this->em->getRepository(UserTransaction::class)
                ->find($id)
        );
    }

    public function createPaymentLink(int $id, UserTransactionRequestDto $dto, User $user): string
    {
        $userTransaction = $this->createAndPersistForProvider($user, $dto->amount);
        $this->em->flush();

        return $this->paymentFactory
            ->getPaymentProvider($dto->provider)
            ->getPaymentLink($userTransaction);
    }

    public function updateUserTransactionStatus(UserTransaction $userTransaction, string $status): void
    {
        $userTransaction->setStatus($status);

        if ($userTransaction->getType() === UserTransaction::INPUT && $status === UserTransaction::STATUS_SUCCESS) {
            $user = $userTransaction->getUser();
            $user->setBalance($user->getBalance() + $userTransaction->getAmount());
        } elseif ($userTransaction->getType() === UserTransaction::INPUT && $status === UserTransaction::STATUS_CENCELLED) {
            $user = $userTransaction->getUser();
            $user->setBalance($user->getBalance() - $userTransaction->getAmount());
        }
    }
}
