<?php

declare(strict_types=1);

namespace App\Action\UserCar;

use App\Dto\UserCar\UserCarDto;
use App\Entity\User;
use App\Repository\UserCarRepository;

final class GetUserCarByIdAction
{
    public function __construct(
        private UserCarRepository $repo,
    ) {
    }

    public function __invoke(int $id, User $user): UserCarDto
    {
        return UserCarDto::fromEntity(
            $this->repo->findOneBy(criteria: compact('id', 'user'))
        );
    }
}
