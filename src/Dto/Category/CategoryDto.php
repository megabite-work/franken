<?php

declare(strict_types=1);

namespace App\Dto\Category;

use App\Entity\Category;

final readonly class CategoryDto
{
    public function __construct(
        public int $id = 2,
        public array $title = ['uz' => 'kategoriya', 'ru' => 'категория', 'uzc' => 'category'],
        public object|array|null $parent = ['id' => 1, 'title' => ['uz' => 'kategoriya', 'ru' => 'категория', 'uzc' => 'category']],
        public ?array $childrens = [['id' => 3, 'title' => ['uz' => 'kategoriya', 'ru' => 'категория', 'uzc' => 'category']]],
    ) {}

    public static function fromEntityFull(?Category $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                parent: CategoryDto::fromEntity($entity->getParent()),
                childrens: CategoryDto::fromEntities($entity->getChildrens()->toArray()),
            )
            : null;
    }

    public static function fromEntityWithParent(?Category $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                parent: CategoryDto::fromEntity($entity->getParent()),
                childrens: null,
            )
            : null;
    }

    public static function fromEntityWithChildrens(?Category $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                childrens: CategoryDto::fromEntities($entity->getChildrens()->toArray()),
                parent: null,
            )
            : null;
    }

    public static function fromEntity(?Category $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                parent: null,
                childrens: null,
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
