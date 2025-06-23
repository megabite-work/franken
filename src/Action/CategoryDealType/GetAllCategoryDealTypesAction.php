<?php

declare(strict_types=1);

namespace App\Action\CategoryDealType;

use App\Dto\CategoryDealType\CategoryDealTypeDto;
use App\Dto\CategoryDealType\CategoryDealTypeQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\CategoryDealTypeRepository;

final class GetAllCategoryDealTypesAction
{
    public function __construct(
        private CategoryDealTypeRepository $repo,
    ) {
    }

    public function __invoke(CategoryDealTypeQueryDto $dto): ListResponse
    {
        $data = $this->repo->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = CategoryDealTypeDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
