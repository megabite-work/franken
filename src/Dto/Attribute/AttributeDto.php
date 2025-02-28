<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Dto\Category\CategoryDto;
use App\Dto\Value\ValueDto;
use App\Entity\Attribute;

final readonly class AttributeDto
{
    public function __construct(
        public int $id = 1,
        public array $title = ['uz' => 'attribut', 'ru' => 'атрибут', 'en' => 'attribute'],
        public ?string $key = 'unique-key',
        public ?string $type = 'text',
        public ?array $values = [],
        public ?array $categories = [],
    ) {}

    public static function fromEntityFull(?Attribute $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                key: $entity->getKey(),
                type: $entity->getType(),
                values: ValueDto::fromEntities($entity->getValues()->toArray()),
                categories: CategoryDto::fromEntities($entity->getCategories()->toArray()),
            )
            : null;
    }

    public static function fromEntityWithValues(?Attribute $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                key: $entity->getKey(),
                type: $entity->getType(),
                values: ValueDto::fromEntities($entity->getValues()->toArray()),
            )
            : null;
    }

    public static function fromEntityWithCategories(?Attribute $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                key: $entity->getKey(),
                type: $entity->getType(),
                categories: CategoryDto::fromEntities($entity->getCategories()->toArray()),
            )
            : null;
    }

    public static function fromEntity(?Attribute $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                key: $entity->getKey(),
                type: $entity->getType(),
            )
            : null;
    }
}
