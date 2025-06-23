<?php

declare(strict_types=1);

namespace App\Schedular;

use App\Action\Tariff\MarkExpiredTariffsInactiveAction;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCronTask(expression: '6 1 * * *', timezone: 'Asia/Tashkent')]
final class MarkExpiredTariffsAsInactiveTask
{
    public function __construct(
        private MarkExpiredTariffsInactiveAction $action,
    ) {
    }

    public function __invoke()
    {
        ($this->action)();
    }
}
