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
        public ?int $status = 0,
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
        public ?\DateTimeInterface $createdAt = null,
        public ?object $user = null,
        public ?object $category = null,
    ) {}

    public static function fromEntityFull(?UserCarAnnouncement $entity): ?static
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
                createdAt: $entity->getCreatedAt(),
                user: UserDto::fromEntity($entity->getUser()),
                category: CategoryDto::fromEntity($entity->getCategory()),
            )
            : null;
    }

    public static function fromEntityWithCategory(?UserCarAnnouncement $entity): ?static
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
                createdAt: $entity->getCreatedAt(),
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
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }
}
