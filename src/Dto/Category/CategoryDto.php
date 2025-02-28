<?php

declare(strict_types=1);

namespace App\Dto\Category;

use App\Entity\Category;

final readonly class CategoryDto
{
    public function __construct(
        public int $id = 1,
        public array $title = ['uz' => 'kategoriya', 'ru' => 'категория', 'en' => 'category'],
        public ?int $parentId = null,
        public ?object $parent = null,
        public ?array $childrens = [],
    ) {}

    public static function fromEntityFull(?Category $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                parent: $entity->getParent() ? new static($entity->getParent()->getId(), $entity->getParent()->getTitle()) : null,
                childrens: $entity->getChildrens()->toArray(),
            )
            : null;
    }

    public static function fromEntityWithParent(?Category $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                parent: $entity->getParent() ? new static($entity->getParent()->getId(), $entity->getParent()->getTitle()) : null,
            )
            : null;
    }

    public static function fromEntityWithChildrens(?Category $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                childrens: $entity->getChildrens()->toArray(),
            )
            : null;
    }

    public static function fromEntity(?Category $entity): ?static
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
            fn(Category $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
