<?php

declare(strict_types=1);

namespace App\Action\CategoryService;

use App\Dto\CategoryServiceEntity\CategoryServiceEntityDto;
use App\Dto\CategoryServiceEntity\CategoryServiceEntityQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\CategoryServiceEntityRepository;

final class GetAllCategoryServicesAction
{
    public function __construct(
        private CategoryServiceEntityRepository $repo
    ) {}

    public function __invoke(CategoryServiceEntityQueryDto $dto): ListResponse
    {
        $data = $this->repo->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $entity = CategoryServiceEntityDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
