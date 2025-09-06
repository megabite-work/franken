<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Dto\Announcement\AnnouncementHistoryDto;
use App\Entity\Announcement;

final readonly class AnnouncementAdminDashboardListDto
{
    public function __construct(
        public ?int $id,
        public ?string $slug,
        public ?\DateTimeInterface $createdAt,
        public ?int $userId,
        public ?string $userFullName,
        public ?string $typeLabel,
        public ?string $categoryTitle,
        public ?string $dealTypeLabel,
        public ?string $status,
        public ?string $statusName,
        public ?bool $isActive,
        public ?string $region,
        public ?string $district,
        public ?array $histories,
        public ?int $moderatorId,
        public ?string $moderatorFullName,
        public ?float $percentage,
    ) {}

    public static function fromEntity(?Announcement $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                slug: $entity->getSlug(),
                createdAt: $entity->getCreatedAt(),
                userId: $entity->getUserId(),
                userFullName: $entity->getUserFullName(),
                typeLabel: $entity->getTypeLabel(),
                categoryTitle: $entity->getCategoryTitle(),
                dealTypeLabel: $entity->getDealTypeLabel(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                isActive: $entity->isActive(),
                region: $entity->getRegion(),
                district: $entity->getDistrict(),
                histories: AnnouncementHistoryDto::fromCollection($entity->getHistories()),
                moderatorId: $entity->getModeratorId(),
                moderatorFullName: $entity->getModeratorFullName(),
                percentage: $entity->getPercentage(),
            )
            : null;
    }
}
