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
        public ?float $postPrice,
        public ?float $topPrice,
        public ?float $percentage,
        public ?bool $isReserved,
        public ?bool $isTop,
        public ?bool $isPost,
        public ?string $postPeriod,
        public ?string $topPeriod,
        public ?string $status,
        public ?string $statusName,
        public ?\DateTimeInterface $createdAt,
    ) {}

    public static function forAnnouncementDashboard(?AnnouncementHistory $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                type: $entity->getType(),
                price: $entity->getPrice(),
                postPrice: $entity->getPostPrice(),
                topPrice: $entity->getTopPrice(),
                percentage: $entity->getPercentage(),
                isReserved: $entity->isReserved(),
                isTop: $entity->isTop(),
                isPost: $entity->isPost(),
                postPeriod: $entity->getPostPeriod(),
                topPeriod: $entity->getTopPeriod(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                createdAt: $entity->getCreatedAt(),
            )
            : null;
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
