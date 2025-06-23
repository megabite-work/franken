<?php

declare(strict_types=1);

namespace App\Action\CategoryDealType;

use App\Dto\CategoryDealType\CategoryDealTypeDto;
use App\Repository\CategoryDealTypeRepository;

final class GetCategoryDealTypeByIdAction
{
    public function __construct(
        private CategoryDealTypeRepository $repo,
    ) {
    }

    public function __invoke(int $id): CategoryDealTypeDto
    {
        return CategoryDealTypeDto::fromEntity(
            $this->repo->findById($id)
        );
    }
}
