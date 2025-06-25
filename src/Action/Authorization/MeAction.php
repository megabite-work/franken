<?php

declare(strict_types=1);

namespace App\Action\Authorization;

use App\Dto\User\UserDto;
use App\Entity\User;
use App\Repository\UserRepository;

final class MeAction
{
    public function __construct(
        private UserRepository $repo,
    ) {
    }

    public function __invoke(User $user): UserDto
    {
        return UserDto::forMe(
            $this->repo->findMe($user->getId())
        );
    }
}
