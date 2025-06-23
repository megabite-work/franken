<?php

declare(strict_types=1);

namespace App\Action\UserTariff;

use App\Repository\UserTariffRepository;

final class ResetUserTariffLimitAction
{
    public function __construct(
        private UserTariffRepository $repo,
    ) {
    }

    public function __invoke()
    {
        $this->repo->resetUserTariffLimit();
    }
}
