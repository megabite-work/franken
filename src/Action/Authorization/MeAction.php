<?php

declare(strict_types=1);

namespace App\Action\Authorization;

use App\Dto\User\UserDto;
use App\Repository\UserRepository;

final class MeAction
{
    public function __construct(
        private UserRepository $repo,
    ) {
    }

    public function __invoke(int $id): UserDto
    {
        return UserDto::forMe(
            $this->repo->findMe($id)
        );
    }
}
