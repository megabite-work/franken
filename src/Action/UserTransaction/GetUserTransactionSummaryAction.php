<?php

declare(strict_types=1);

namespace App\Action\UserTransaction;

use App\Repository\UserTransactionRepository;

final class GetUserTransactionSummaryAction
{
    public function __construct(
        private UserTransactionRepository $repo,
    ) {}

    public function __invoke(int $userId): array
    {
        return $this->repo->getSummaryByUser($userId);
    }
}
