<?php

declare(strict_types=1);

namespace App\Dto\Category;

use App\Entity\Category;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class CategoryDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        #[OA\Property(type: 'object', example: ['uz' => 'kategoriya', 'ru' => 'категория', 'uzc' => 'category'])]
        public ?array $title = null,
        #[OA\Property(type: 'object', ref: new Model(type: CategoryDto::class))]
        public ?object $parent = null,
        #[OA\Property(type: 'array', items: new OA\Items(ref: new Model(type: CategoryDto::class)))]
        public ?array $childrens = null,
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
