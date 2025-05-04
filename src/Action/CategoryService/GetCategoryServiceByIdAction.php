<?php

declare(strict_types=1);

namespace App\Action\CategoryService;

use App\Dto\CategoryServiceEntity\CategoryServiceEntityDto;
use App\Repository\CategoryServiceEntityRepository;

final class GetCategoryServiceByIdAction
{
    public function __construct(
        private CategoryServiceEntityRepository $repo
    ) {}
    
    public function __invoke(int $id): CategoryServiceEntityDto
    {
        return CategoryServiceEntityDto::fromEntity(
            $this->repo->findById($id)
        );
    }
}
