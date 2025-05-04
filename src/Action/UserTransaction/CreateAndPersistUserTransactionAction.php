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

    public function __invoke(
        User $user,
        string $type,
        float $amount,
        string $why,
        ?string $source = null,
        ?string $status = null
    ): UserTransaction {
        $userTransaction = new UserTransaction($user, $type, $amount, $why, $source, $status);
        $this->em->persist($userTransaction);

        return $userTransaction;
    }
}
