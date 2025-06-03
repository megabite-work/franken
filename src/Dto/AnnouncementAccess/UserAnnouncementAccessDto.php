<?php

declare(strict_types=1);

namespace App\Dto\AnnouncementAccess;

use App\Entity\AnnouncementAccess;
use OpenApi\Attributes as OA;

final readonly class UserAnnouncementAccessDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        public int|object|null $announcement,
        #[OA\Property(type: 'string', example: AnnouncementAccess::TYPE_USER_CAR)]
        public ?string $type,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $startedAt,
    ) {}

    public static function fromEntity(?AnnouncementAccess $entity, ?object $announcement = null): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                announcement: $announcement ?? $entity->getAnnouncementId(),
                type: $entity->getType(),
                startedAt: $entity->getCreatedAt(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn(AnnouncementAccess $entity): UserAnnouncementAccessDto => static::fromEntity($entity),
            $entities
        );
    }
}
