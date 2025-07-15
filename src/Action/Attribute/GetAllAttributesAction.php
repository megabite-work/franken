<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeCategoryDealTypeDto;
use App\Dto\Attribute\AttributeQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\AttributeCategoryDealTypeRepository;

final class GetAllAttributesAction
{
    public function __construct(
        private AttributeCategoryDealTypeRepository $repo,
    ) {}

    public function __invoke(AttributeQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = AttributeCategoryDealTypeDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
