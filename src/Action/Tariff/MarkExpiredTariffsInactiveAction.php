<?php

declare(strict_types=1);

namespace App\Action\Tariff;

use App\Repository\TariffRepository;

final class MarkExpiredTariffsInactiveAction
{
    public function __construct(
        private TariffRepository $repo,
    ) {
    }

    public function __invoke()
    {
        $this->repo->markExpiredTariffsAsInactive();
    }
}
