<?php

declare(strict_types=1);

namespace App\Action\AttributeValue;

use App\Dto\AttributeValue\AttributeValueDto;
use App\Dto\AttributeValue\AttributeValueQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\AttributeValueRepository;

final class GetAllAttributeValuesAction
{
    public function __construct(
        private AttributeValueRepository $attributeValueRepository,
    ) {
    }

    public function __invoke(AttributeValueQueryDto $dto): ListResponse
    {
        $data = $this->attributeValueRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $entity = $dto->withAttribute
                ? AttributeValueDto::fromEntityFull($entity)
                : AttributeValueDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
