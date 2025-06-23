<?php

declare(strict_types=1);

namespace App\Action\RealEstate;

use App\Dto\RealEstate\RealEstateDto;
use App\Entity\User;
use App\Repository\RealEstateRepository;

final class GetRealEstateByIdAction
{
    public function __construct(
        private RealEstateRepository $repo,
    ) {
    }

    public function __invoke(int $id, User $user): RealEstateDto
    {
        return RealEstateDto::fromEntity(
            $this->repo->findOneBy(criteria: compact('id', 'user'))
        );
    }
}
