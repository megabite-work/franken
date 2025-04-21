<?php

declare(strict_types=1);

namespace App\Dto\CategoryServiceEntity;

use App\Dto\Category\CategoryDto;
use App\Dto\Service\ServiceDto;
use App\Entity\CategoryServiceEntity;

final readonly class CategoryServiceEntityDto
{
    public function __construct(
        public ?int $id = null,
        public ?object $category = null,
        public ?object $service = null,
        public ?bool $isActive = null,
        public ?int $announcementCount = null,
    ) {}

    public static function fromEntity(?CategoryServiceEntity $entity, ?int $announcementCount = null): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                category: CategoryDto::fromEntity($entity->getCategory()),
                service: ServiceDto::fromEntity($entity->getService()),
                isActive: $entity->getIsActive(),
                announcementCount: $announcementCount,
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn(CategoryServiceEntity $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
