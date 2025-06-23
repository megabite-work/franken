<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeCategoryServiceDto;
use App\Dto\Attribute\AttributeQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\AttributeCategoryServiceRepository;

final class GetAllAttributesAction
{
    public function __construct(
        private AttributeCategoryServiceRepository $repo,
    ) {
    }

    public function __invoke(AttributeQueryDto $dto): ListResponse
    {
        $data = $this->repo->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = AttributeCategoryServiceDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
