<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeDto;
use App\Dto\Attribute\AttributeQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\AttributeRepository;

final class GetAllAttributesAction
{
    public function __construct(
        private AttributeRepository $repo,
    ) {}

    public function __invoke(AttributeQueryDto $dto): ListResponse
    {
        $data = $this->repo->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $entity = $dto->withAttributeValues
                ? AttributeDto::fromEntityFull($entity)
                : AttributeDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
