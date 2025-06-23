<?php

declare(strict_types=1);

namespace App\Schedular;

use App\Action\UserTariff\ResetUserTariffLimitAction;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCronTask(expression: '4 1 * * *', timezone: 'Asia/Tashkent')]
final class ResetUserTariffLimitTask
{
    public function __construct(
        private ResetUserTariffLimitAction $action,
    ) {
    }

    public function __invoke(): void
    {
        ($this->action)();
    }
}
