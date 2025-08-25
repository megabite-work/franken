<?php

declare(strict_types=1);

namespace App\Action\AttributeCategoryDealType;

use App\Dto\AttributeCategoryDealType\AttributeCategoryDealTypeDto;
use App\Repository\AttributeCategoryDealTypeRepository;

final class GetAttributeCategoryDealTypeByIdAction
{
    public function __construct(
        private AttributeCategoryDealTypeRepository $repo,
    ) {}

    public function __invoke(int $id): AttributeCategoryDealTypeDto
    {
        return AttributeCategoryDealTypeDto::fromEntity(
            $this->repo->findByIdWithAttribute($id)
        );
    }
}
