<?php

declare(strict_types=1);

namespace App\Action\Category;

use App\Dto\Category\CategoryDto;
use App\Dto\Category\CategoryQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\CategoryRepository;

final class GetAllCategoriesAction
{
    public function __construct(
        private CategoryRepository $repo,
    ) {
    }

    public function __invoke(CategoryQueryDto $dto): ListResponse
    {
        $data = $this->repo->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            if ($dto->withParent && $dto->withChildrens) {
                $entity = CategoryDto::fromEntityFull($entity);
            } elseif ($dto->withParent) {
                $entity = CategoryDto::fromEntityWithParent($entity);
            } elseif ($dto->withChildrens) {
                $entity = CategoryDto::fromEntityWithChildrens($entity);
            } else {
                $entity = CategoryDto::fromEntity($entity);
            }
        });

        return new ListResponse($data);
    }
}
