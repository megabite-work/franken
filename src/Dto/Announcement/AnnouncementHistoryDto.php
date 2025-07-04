<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Entity\AnnouncementHistory;
use Doctrine\Common\Collections\Collection;

final readonly class AnnouncementHistoryDto
{
    public function __construct(
        public ?int $id,
        public ?string $type,
        public ?float $price,
        public ?float $percentage,
        public ?bool $isReserved,
        public ?bool $isTop,
        public ?string $period,
    ) {}

    public static function forAnnouncementDashboard(?AnnouncementHistory $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                type: $entity->getType(),
                price: $entity->getPrice(),
                percentage: $entity->getPercentage(),
                isReserved: $entity->isReserved(),
                isTop: $entity->isTop(),
                period: $entity->getPeriod(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn(AnnouncementHistory $entity): AnnouncementHistoryDto => static::forAnnouncementDashboard($entity),
            $entities
        );
    }

    public static function fromCollection(Collection $entities): array
    {
        return $entities
            ->map(
                fn(AnnouncementHistory $entity): AnnouncementHistoryDto => self::forAnnouncementDashboard($entity)
            )
            ->toArray();
    }
}
