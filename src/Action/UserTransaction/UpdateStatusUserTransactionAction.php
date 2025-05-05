<?php

declare(strict_types=1);

namespace App\Action\UserTransaction;

use App\Entity\UserTransaction;

final class UpdateStatusUserTransactionAction
{
    public function __invoke(UserTransaction $userTransaction, string $status): void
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
