<?php

declare(strict_types=1);

namespace App\Schedular;

use App\Manager\TariffManager;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCronTask(expression: '6 1 * * *', timezone: 'Asia/Tashkent')]
final class MarkExpiredTariffsAsInactiveTask
{
    public function __construct(
        private TariffManager $tariffManager
    ) {}

    public function __invoke()
    {
        $this->tariffManager->markExpiredTariffsAsInactive();
    }
}
