<?php

declare(strict_types=1);

namespace App\Dto\UserFavorite;

use App\Entity\UserFavorite;

final readonly class UserFavoriteDto
{
    public function __construct(
        public int $id = 1,
        public ?int $announcementId = null,
        public ?string $type = 'transport',
        public ?string $title = 'Premium',
        public ?array $filter = ['name' => 'Premium', 'price' => '1000'],
        public bool $isActive = true,
        public \DateTimeInterface|string $createdAt = '2025-01-01 00:00:00',
    ) {}

    public static function fromEntityFull(?UserFavorite $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                announcementId: $entity->getAnnouncementId(),
                title: $entity->getTitle(),
                type: $entity->getType(),
                filter: $entity->getFilter(),
                isActive: $entity->getIsActive(),
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }

    public static function fromEntity(?UserFavorite $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                announcementId: $entity->getAnnouncementId(),
                title: $entity->getTitle(),
                type: $entity->getType(),
                filter: $entity->getFilter(),
                isActive: $entity->getIsActive(),
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn(UserFavorite $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
