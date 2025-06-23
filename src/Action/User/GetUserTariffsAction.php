<?php

declare(strict_types=1);

namespace App\Action\User;

use App\Dto\UserTariff\UserTariffDto;
use App\Entity\User;
use App\Repository\UserTariffRepository;

final class GetUserTariffsAction
{
    public function __construct(
        private UserTariffRepository $repo,
    ) {
    }

    public function __invoke(User $user): array
    {
        return UserTariffDto::fromEntities(
            $this->repo->findByUser($user)
        );
    }
}
