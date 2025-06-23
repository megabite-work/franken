<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Entity\AnnouncementHistory;
use OpenApi\Attributes as OA;

final readonly class AnnouncementHistoryDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: AnnouncementHistory::TYPE_POST)]
        public ?string $type,
        #[OA\Property(type: 'numeric', example: 10000.00)]
        public ?float $price,
        #[OA\Property(type: 'numeric', example: 20)]
        public ?float $percentage,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isReserved,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $startedAt,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $endedAt,
    ) {
    }

    public static function forAnnouncementDashboard(?AnnouncementHistory $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                type: $entity->getType(),
                price: $entity->getPrice(),
                percentage: $entity->getPercentage(),
                isReserved: $entity->isReserved(),
                startedAt: $entity->getStartedAt(),
                endedAt: $entity->getEndedAt(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn (AnnouncementHistory $entity): AnnouncementHistoryDto => static::forAnnouncementDashboard($entity),
            $entities
        );
    }
}
