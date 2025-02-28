<?php

declare(strict_types=1);

namespace App\Dto\Value;

use App\Dto\Attribute\AttributeDto;
use App\Entity\Value;

final readonly class ValueDto
{
    public function __construct(
        public int $id = 1,
        public array $title = ['uz' => 'qiymat', 'ru' => 'значение', 'en' => 'value'],
        public ?object $attribute = null,
    ) {}

    public static function fromEntityFull(?Value $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                attribute: AttributeDto::fromEntity($entity->getAttribute()),
            )
            : null;
    }

    public static function fromEntity(?Value $entity): ?static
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
            fn(Value $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
