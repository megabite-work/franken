<?php

declare(strict_types=1);

namespace App\Action\User;

use App\Dto\User\UserSummaryDto;
use App\Repository\UserRepository;

final class GetUsersSummaryAction
{
    public function __construct(
        private UserRepository $repo,
    ) {
    }

    public function __invoke(): UserSummaryDto
    {
        return UserSummaryDto::fromArray($this->repo->getAllUsersSummary());
    }
}
