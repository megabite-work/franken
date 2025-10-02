<?php

declare(strict_types=1);

namespace App\Action\UserTransaction;

use App\Dto\UserTransaction\UserTransactionSummaryDto;
use App\Repository\UserTransactionRepository;

final class GetUserTransactionSummaryForClientAction
{
    public function __construct(
        private UserTransactionRepository $repo,
    ) {}

    public function __invoke(int $userId): UserTransactionSummaryDto
    {
        return UserTransactionSummaryDto::fromArray($this->repo->getSummaryByUser($userId));
    }
}
