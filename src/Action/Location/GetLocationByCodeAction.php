<?php

declare(strict_types=1);

namespace App\Action\Location;

use App\Entity\Location;
use App\Repository\LocationRepository;

final class GetLocationByCodeAction
{
    public function __construct(
        private LocationRepository $repo,
    ) {
    }

    public function __invoke(string $code): ?Location
    {
        return $this->repo->findOneBy(['code' => $code]);
    }
}
