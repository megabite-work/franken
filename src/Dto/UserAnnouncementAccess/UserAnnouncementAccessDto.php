<?php

declare(strict_types=1);

namespace App\Dto\UserAnnouncementAccess;

use App\Entity\UserAnnouncementAccess;
use OpenApi\Attributes as OA;

final readonly class UserAnnouncementAccessDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        public int|object|null $announcement = null,
        #[OA\Property(type: 'string', example: UserAnnouncementAccess::TYPE_USER_CAR)]
        public ?string $type = null,
        #[OA\Property(type: 'datetime', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $startedAt = null,
        #[OA\Property(type: 'datetime', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $expiresAt = null,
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
