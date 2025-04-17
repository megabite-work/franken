<?php

declare(strict_types=1);

namespace App\Schedular;

use App\Manager\UserTariffManager;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCronTask(expression: '4 1 * * *', timezone: 'Asia/Tashkent')]
final class ResetExpiredUserTariffTask
{
    public function __construct(
        private UserTariffManager $userTariffManager
    ) {}

    public function __invoke()
    {
        $this->userTariffManager->resetExpiredUserTariffs();
    }
}
