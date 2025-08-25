<?php

declare(strict_types=1);

namespace App\Action\Bonus;

use App\Dto\Bonus\BonusDto;
use App\Repository\BonusRepository;

final class GetBonusByIdAction
{
    public function __construct(
        private BonusRepository $repo,
    ) {}

    public function __invoke(int $id): BonusDto
    {
        return BonusDto::fromEntity(
            $this->repo->find($id)
        );
    }
}
