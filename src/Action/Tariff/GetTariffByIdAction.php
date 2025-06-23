<?php

declare(strict_types=1);

namespace App\Action\Tariff;

use App\Dto\Tariff\TariffDto;
use App\Repository\TariffRepository;

final class GetTariffByIdAction
{
    public function __construct(
        private TariffRepository $repo,
    ) {
    }

    public function __invoke(int $id): TariffDto
    {
        return TariffDto::fromEntity(
            $this->repo->find($id)
        );
    }
}
