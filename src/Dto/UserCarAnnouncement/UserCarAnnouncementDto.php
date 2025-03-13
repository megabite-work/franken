<?php

declare(strict_types=1);

namespace App\Dto\UserCarAnnouncement;

use App\Dto\Category\CategoryDto;
use App\Dto\User\UserDto;
use App\Entity\UserCarAnnouncement;

final readonly class UserCarAnnouncementDto
{
    public function __construct(
        public int $id = 1,
        public ?int $userId = null,
        public ?int $categoryId = null,
        public ?int $serviceId = null,
        public float $price = 0,
        public ?array $images = [],
        public ?array $videos = [],
        public ?array $address = [],
        public ?int $views = 0,
        public ?string $status = null,
        public ?array $statusName = null,
        public ?array $priceOptions = [],
        public ?array $details = [],
        public ?array $fuelType = [],
        public ?float $engineSize = 0,
        public ?string $engineType = null,
        public ?string $transmission = null,
        public ?string $bodyType = null,
        public ?int $manufacturingYear = null,
        public ?string $color = null,
        public ?string $state = null,
        public ?int $drivenKm = null,
        public ?bool $isReposition = null,
        public ?\DateTimeInterface $createdAt = null,
        public ?\DateTimeInterface $sendModerationAt = null,
        public ?\DateTimeInterface $expiredAt = null,
        public ?\DateTimeInterface $stoppedAt = null,
        public ?\DateTimeInterface $deletedAt = null,
        public ?object $user = null,
        public ?object $category = null,
        public ?object $operator = null,
    ) {}

    public static function fromEntityFull(?UserCarAnnouncement $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                serviceId: $entity->getService()->getId(),
                price: $entity->getPrice(),
                images: $entity->getImages(),
                videos: $entity->getVideos(),
                address: $entity->getAddress(),
                views: $entity->getViews(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                priceOptions: $entity->getPriceOptions(),
                details: $entity->getDetails(),
                fuelType: $entity->getFuelType(),
                engineSize: $entity->getEngineSize(),
                engineType: $entity->getEngineType(),
                transmission: $entity->getTransmission(),
                bodyType: $entity->getBodyType(),
                manufacturingYear: $entity->getManufacturingYear(),
                color: $entity->getColor(),
                state: $entity->getState(),
                drivenKm: $entity->getDrivenKm(),
                isReposition: $entity->getIsReposition(),
                createdAt: $entity->getCreatedAt(),
                sendModerationAt: $entity->getSendModerationAt(),
                expiredAt: $entity->getExpiredAt(),
                stoppedAt: $entity->getStoppedAt(),
                deletedAt: $entity->getDeletedAt(),
                user: UserDto::fromEntity($entity->getUser()),
                category: CategoryDto::fromEntity($entity->getCategory()),
                operator: UserDto::fromOperator($entity->getOperator()),
            )
            : null;
    }

    public static function fromEntityWithCategory(?UserCarAnnouncement $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                userId: $entity->getUser()->getId(),
                serviceId: $entity->getService()->getId(),
                price: $entity->getPrice(),
                images: $entity->getImages(),
                videos: $entity->getVideos(),
                address: $entity->getAddress(),
                views: $entity->getViews(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                priceOptions: $entity->getPriceOptions(),
                details: $entity->getDetails(),
                fuelType: $entity->getFuelType(),
                engineSize: $entity->getEngineSize(),
                engineType: $entity->getEngineType(),
                transmission: $entity->getTransmission(),
                bodyType: $entity->getBodyType(),
                manufacturingYear: $entity->getManufacturingYear(),
                color: $entity->getColor(),
                state: $entity->getState(),
                drivenKm: $entity->getDrivenKm(),
                isReposition: $entity->getIsReposition(),
                createdAt: $entity->getCreatedAt(),
                sendModerationAt: $entity->getSendModerationAt(),
                expiredAt: $entity->getExpiredAt(),
                stoppedAt: $entity->getStoppedAt(),
                deletedAt: $entity->getDeletedAt(),
                category: CategoryDto::fromEntity($entity->getCategory()),
            )
            : null;
    }

    public static function fromEntity(?UserCarAnnouncement $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                userId: $entity->getUser()->getId(),
                categoryId: $entity->getCategory()->getId(),
                serviceId: $entity->getService()->getId(),
                price: $entity->getPrice(),
                images: $entity->getImages(),
                videos: $entity->getVideos(),
                address: $entity->getAddress(),
                views: $entity->getViews(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                priceOptions: $entity->getPriceOptions(),
                details: $entity->getDetails(),
                fuelType: $entity->getFuelType(),
                engineSize: $entity->getEngineSize(),
                engineType: $entity->getEngineType(),
                transmission: $entity->getTransmission(),
                bodyType: $entity->getBodyType(),
                manufacturingYear: $entity->getManufacturingYear(),
                color: $entity->getColor(),
                state: $entity->getState(),
                drivenKm: $entity->getDrivenKm(),
                isReposition: $entity->getIsReposition(),
                createdAt: $entity->getCreatedAt(),
                sendModerationAt: $entity->getSendModerationAt(),
                expiredAt: $entity->getExpiredAt(),
                stoppedAt: $entity->getStoppedAt(),
                deletedAt: $entity->getDeletedAt(),
            )
            : null;
    }
}
