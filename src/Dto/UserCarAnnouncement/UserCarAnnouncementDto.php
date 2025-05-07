<?php

declare(strict_types=1);

namespace App\Dto\UserCarAnnouncement;

use App\Dto\Category\CategoryDto;
use App\Dto\User\UserDto;
use App\Entity\UserCarAnnouncement;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;

final readonly class UserCarAnnouncementDto
{
    public function __construct(
        #[Groups(['client', 'admin'])]
        public int $id = 1,
        #[Groups(['client', 'admin'])]
        public string $slug = 'AI-2500001',
        #[Groups(['client', 'admin'])]
        public ?int $userId = null,
        #[Groups(['client', 'admin'])]
        public ?int $categoryId = null,
        #[Groups(['client', 'admin'])]
        public ?int $serviceId = null,
        #[Groups(['client', 'admin'])]
        public ?array $price = null,
        #[Groups(['client', 'admin'])]
        public ?string $currency = null,
        #[Groups(['client', 'admin'])]
        public ?array $images = [],
        #[Groups(['client', 'admin'])]
        public ?array $videos = [],
        #[Groups(['client', 'admin'])]
        public ?array $address = [],
        #[Groups(['client', 'admin'])]
        public ?array $location = [],
        #[Groups(['client', 'admin'])]
        public ?int $views = 0,
        #[Groups(['client', 'admin'])]
        public ?string $status = null,
        #[Groups(['client', 'admin'])]
        public ?array $statusName = null,
        #[Groups(['client', 'admin'])]
        public ?array $priceOptions = [],
        #[Groups(['client', 'admin'])]
        public ?array $details = [],
        #[Groups(['client', 'admin'])]
        public ?array $fuelType = [],
        #[Groups(['client', 'admin'])]
        public ?float $engineSize = 0,
        #[Groups(['client', 'admin'])]
        public ?string $engineType = null,
        #[Groups(['client', 'admin'])]
        public ?string $transmission = null,
        #[Groups(['client', 'admin'])]
        public ?string $bodyType = null,
        #[Groups(['client', 'admin'])]
        public ?int $manufacturingYear = null,
        #[Groups(['client', 'admin'])]
        public ?string $color = null,
        #[Groups(['client', 'admin'])]
        public ?string $state = null,
        #[Groups(['client', 'admin'])]
        public ?int $drivenKm = null,
        #[Groups(['admin'])]
        public ?bool $isReposition = null,
        #[Groups(['client', 'admin'])]
        public ?\DateTimeInterface $createdAt = null,
        #[Groups(['admin'])]
        public ?\DateTimeInterface $sendModerationAt = null,
        #[Groups(['admin'])]
        public ?\DateTimeInterface $expiredAt = null,
        #[Groups(['admin'])]
        public ?\DateTimeInterface $stoppedAt = null,
        #[Groups(['admin'])]
        public ?\DateTimeInterface $deletedAt = null,
        #[Groups(['client', 'admin'])]
        public ?object $user = null,
        #[Groups(['client', 'admin'])]
        public ?object $category = null,
        #[Groups(['admin'])]
        public ?object $operator = null,
        #[Groups(['client'])]
        public ?bool $hasUserAnnouncementAccess = null,
    ) {}

    public static function fromEntityFull(?UserCarAnnouncement $entity, bool $hasUserAnnouncementAccess = false): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                slug: $entity->getSlug(),
                serviceId: $entity->getService()->getId(),
                price: $entity->getPrice(),
                currency: $entity->getCurrency(),
                images: $entity->getImages(),
                videos: $entity->getVideos(),
                address: $entity->getAddress(),
                location: $entity->getLocation(),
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
                createdAt: $entity->getCreatedAt(),
                user: UserDto::fromEntity($entity->getUser()),
                category: CategoryDto::fromEntity($entity->getCategory()),
                hasUserAnnouncementAccess: $hasUserAnnouncementAccess
            )
            : null;
    }

    public static function fromEntityWithCategory(?UserCarAnnouncement $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                slug: $entity->getSlug(),
                userId: $entity->getUser()->getId(),
                serviceId: $entity->getService()->getId(),
                price: $entity->getPrice(),
                currency: $entity->getCurrency(),
                images: $entity->getImages(),
                videos: $entity->getVideos(),
                address: $entity->getAddress(),
                location: $entity->getLocation(),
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
                slug: $entity->getSlug(),
                price: $entity->getPrice(),
                currency: $entity->getCurrency(),
                images: $entity->getImages(),
                videos: $entity->getVideos(),
                address: $entity->getAddress(),
                location: $entity->getLocation(),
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
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }

    public static function forDashboard(?UserCarAnnouncement $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                slug: $entity->getSlug(),
                serviceId: $entity->getService()->getId(),
                price: $entity->getPrice(),
                currency: $entity->getCurrency(),
                images: $entity->getImages(),
                videos: $entity->getVideos(),
                address: $entity->getAddress(),
                location: $entity->getLocation(),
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

    public static function fromEntities(?array $entities): ?array
    {
        return $entities
            ? \array_map(
                fn(UserCarAnnouncement $entity) => self::fromEntity($entity),
                $entities
            )
            : null;
    }
}
