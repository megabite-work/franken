<?php

declare(strict_types=1);

namespace App\Dto\AttributeValue;

use App\Dto\Attribute\AttributeDto;
use App\Entity\AttributeValue;

final readonly class AttributeValueDto
{
    public function __construct(
        public int $id = 1,
        public array $title = ['uz' => 'qiymat', 'ru' => 'значение', 'uzc' => 'attribute-value'],
        public ?object $attribute = null,
    ) {}

    public static function fromEntityFull(?AttributeValue $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                attribute: AttributeDto::fromEntity($entity->getAttribute()),
            )
            : null;
    }

    public static function fromEntity(?AttributeValue $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn(AttributeValue $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
