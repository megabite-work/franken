<?php

declare(strict_types=1);

namespace App\Action\UserTransaction;

use App\Dto\UserTransaction\UserTransactionDto;
use App\Repository\UserTransactionRepository;

final class GetUserTransactionByIdAction
{
    public function __construct(
        private UserTransactionRepository $repo,
    ) {
    }

    public function __invoke(int $id): UserTransactionDto
    {
        return UserTransactionDto::fromEntity(
            $this->repo->findById($id)
        );
    }
}
