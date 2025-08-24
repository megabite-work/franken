<?php

declare(strict_types=1);

namespace App\Action\AttributeCategoryDealType;

use App\Dto\AttributeCategoryDealType\AttributeCategoryDealTypeDto;
use App\Dto\AttributeCategoryDealType\AttributeCategoryDealTypeQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\AttributeCategoryDealTypeRepository;

final class GetAllAttributeCategoryDealTypesAction
{
    public function __construct(
        private AttributeCategoryDealTypeRepository $repo,
    ) {}

    public function __invoke(AttributeCategoryDealTypeQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = AttributeCategoryDealTypeDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
