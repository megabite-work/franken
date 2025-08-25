<?php

declare(strict_types=1);

namespace App\Action\Category;

use App\Dto\Category\CategoryDto;
use App\Enum\AnnouncementType;
use App\Repository\CategoryRepository;

final class GetAllCategoriesForParametersAction
{
    public function __construct(
        private CategoryRepository $repo,
    ) {}

    public function __invoke(AnnouncementType $type): array
    {
        $data = $this->repo->GetAllCategoriesForParameters($type);

        \array_walk_recursive($data, function (&$entity) {
            $entity = CategoryDto::fromEntity($entity);
        });

        return $data;
    }
}
