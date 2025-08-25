<?php

declare(strict_types=1);

namespace App\Action\Bonus;

use App\Dto\Bonus\BonusDto;
use App\Dto\Response\ListResponse;
use App\Repository\BonusRepository;

final class GetAllBonusesAction
{
    public function __construct(
        private BonusRepository $repo,
    ) {}

    public function __invoke(): ListResponse
    {
        $data = $this->repo->findAll();

        \array_walk_recursive($data, function (&$entity) {
            $entity = BonusDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
