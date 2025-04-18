<?php

declare(strict_types=1);

namespace App\Schedular;

use App\Manager\CurrencyRateManager;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCronTask(expression: '0 1 * * *', timezone: 'Asia/Tashkent')]
final class UpdateCurrencyRateTask
{
    public function __construct(
        private CurrencyRateManager $currencyRateManager
    ) {}

    public function __invoke()
    {
        $this->currencyRateManager->fetchAndUpsert();
    }
}
