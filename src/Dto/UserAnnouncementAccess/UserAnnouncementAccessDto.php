<?php

declare(strict_types=1);

namespace App\Dto\UserAnnouncementAccess;

use App\Entity\UserAnnouncementAccess;

final readonly class UserAnnouncementAccessDto
{
    public function __construct(
        public int $id = 1,
        public int|object|null $announcement = null,
        public ?string $type = UserAnnouncementAccess::TYPE_USER_CAR,
        public \DateTimeInterface|string $startedAt = '2025-01-01 00:00:00',
        public \DateTimeInterface|string $expiresAt = '2025-01-15 00:00:00',
    ) {}

    public static function fromEntity(?UserAnnouncementAccess $entity, ?object $announcement = null): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                announcement: $announcement ?? $entity->getAnnouncementId(),
                type: $entity->getType(),
                startedAt: $entity->getCreatedAt(),
                expiresAt: $entity->getExpiresAt(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn(UserAnnouncementAccess $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
