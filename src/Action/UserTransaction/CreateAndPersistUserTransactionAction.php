<?php

declare(strict_types=1);

namespace App\Action\UserTransaction;

use App\Entity\User;
use App\Entity\UserTransaction;
use Doctrine\ORM\EntityManagerInterface;

final class CreateAndPersistUserTransactionAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function createAndPersist(User $user, string $type, float $amount, string $why, ?string $source = null, ?string $status = null): UserTransaction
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

    public function createAndPersistForAnnouncement(User $user, float $amount, string $why, int $source, ?string $status = null): UserTransaction
    {
        return $this->createAndPersist(
            $user,
            UserTransaction::OUTPUT,
            $amount,
            $why,
            (string) $source,
            $status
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
}
