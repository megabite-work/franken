<?php

declare(strict_types=1);

namespace App\Dto\CategoryDealType;

use App\Dto\Category\CategoryDto;
use App\Entity\CategoryDealType;
use App\Enum\DealType;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class CategoryDealTypeDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        #[OA\Property(type: 'object', ref: new Model(type: CategoryDto::class))]
        public ?object $category = null,
        #[OA\Property(type: 'string', enum: DealType::class)]
        public ?DealType $dealType = null,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive = null,
        #[OA\Property(type: 'integer', example: 5)]
        public ?int $announcementCount = null,
    ) {
    }

    public static function fromEntity(?CategoryDealType $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                category: CategoryDto::fromEntity($entity->getCategory()),
                dealType: $entity->getDealType(),
                isActive: $entity->isActive(),
                announcementCount: $entity->getAnnouncementCount(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn (CategoryDealType $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
