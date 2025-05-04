<?php

declare(strict_types=1);

namespace App\Dto\CategoryServiceEntity;

use App\Dto\Category\CategoryDto;
use App\Dto\Service\ServiceDto;
use App\Entity\CategoryServiceEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class CategoryServiceEntityDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        #[OA\Property(type: 'object', ref: new Model(type: CategoryDto::class))]
        public ?object $category = null,
        #[OA\Property(type: 'object', ref: new Model(type: ServiceDto::class))]
        public ?object $service = null,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive = null,
        #[OA\Property(type: 'integer', example: 5)]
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
