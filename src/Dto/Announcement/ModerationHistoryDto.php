<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Entity\ModerationHistory;
use Doctrine\Common\Collections\Collection;

final readonly class ModerationHistoryDto
{
    public function __construct(
        public ?int $id,
        public ?string $status,
        public ?\DateTimeInterface $startedAt,
        public ?\DateTimeInterface $finishedAt,
    ) {}

    public static function forAnnouncementDashboard(?ModerationHistory $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                status: $entity->getStatus(),
                startedAt: $entity->getStartedAt(),
                finishedAt: $entity->getFinishedAt(),
            )
            : null;
    }

    public static function fromCollection(Collection $entities): array
    {
        return $entities
            ->map(
                fn(ModerationHistory $entity): self => self::forAnnouncementDashboard($entity)
            )
            ->toArray();
    }
}
