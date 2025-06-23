<?php

declare(strict_types=1);

namespace App\Schedular;

use App\Action\CurrencyRate\UpsertCurrencyRateAction;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCronTask(expression: '0 1 * * *', timezone: 'Asia/Tashkent')]
final class UpdateCurrencyRateTask
{
    public function __construct(
        private UpsertCurrencyRateAction $action,
    ) {
    }

    public function __invoke()
    {
        ($this->action)();
    }
}
