<?php

declare(strict_types=1);

namespace App\Action\User;

use App\Dto\User\UserDto;
use App\Repository\UserRepository;

final class GetAnnouncementAccessesByIdAction
{
    public function __construct(
        private UserRepository $repo,
    ) {
    }

    public function __invoke(int $id): UserDto
    {
        return UserDto::forShowContact(
            $this->repo->find($id)
        );
    }
}
