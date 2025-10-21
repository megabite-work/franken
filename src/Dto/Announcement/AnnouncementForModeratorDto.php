<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Entity\ModerationHistory;
use Doctrine\Common\Collections\Collection;

final class AnnouncementForModeratorDto
{
    public function __construct(
        public ?int $id,
        public ?int $announcementId,
        public ?string $slug,
        public ?string $status,
        public ?\DateTimeInterface $startedAt,
        public ?\DateTimeInterface $finishedAt,
    ) {}

    public static function forModerator(?ModerationHistory $entity): ?self
    {
        return $entity
            ? new self(
                id: $entity->getId(),
                announcementId: $entity->getAnnouncement()->getId(),
                slug: $entity->getAnnouncement()->getSlug(),
                status: $entity->getStatus(),
                startedAt: $entity->getStartedAt(),
                finishedAt: $entity->getFinishedAt()
            )
            : null;
    }

    public static function fromCollection(?Collection $collection): array
    {
        return $collection
            ->map(fn(ModerationHistory $entity): ?AnnouncementForModeratorDto => self::forModerator($entity))
            ->toArray();
    }
}
