<?php

declare(strict_types=1);

namespace App\Action\Category;

use App\Dto\Category\CategoryDto;
use App\Repository\CategoryRepository;

final class GetCategoryByIdAction
{
    public function __construct(
        private CategoryRepository $repo,
    ) {
    }

    public function __invoke(int $id): CategoryDto
    {
        return CategoryDto::fromEntityFull(
            $this->repo->findById($id)
        );
    }
}
