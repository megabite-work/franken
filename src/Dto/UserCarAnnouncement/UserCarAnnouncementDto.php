<?php

declare(strict_types=1);

namespace App\Dto\UserCarAnnouncement;

use App\Dto\Category\CategoryDto;
use App\Dto\Service\ServiceDto;
use App\Dto\User\UserDto;
use App\Entity\CurrencyRate;
use App\Entity\UserCarAnnouncement;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;

final readonly class UserCarAnnouncementDto
{
    public function __construct(
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'AI-2500001')]
        public ?string $slug,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $userId,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $categoryId,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $serviceId,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'object', properties: [
            new OA\Property(property: CurrencyRate::UZS, type: 'float', example: 1300000),
            new OA\Property(property: CurrencyRate::USD, type: 'float', example: 100),
        ])]
        public ?array $price,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: CurrencyRate::UZS)]
        public ?string $currency,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'object', properties: [
            new OA\Property(property: 'url', type: 'string', format: 'uri', example: 'https://example.com/image.jpg'),
            new OA\Property(property: 'title', type: 'string', nullable: true, example: 'Main Image'),
        ]))]
        public ?array $images,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'object', properties: [
            new OA\Property(property: 'url', type: 'string', format: 'uri', example: 'https://example.com/video.mp4'),
            new OA\Property(property: 'title', type: 'string', nullable: true, example: 'Main video'),
        ]))]
        public ?array $videos,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'object', properties: [
            new OA\Property(property: 'region', type: 'string'),
            new OA\Property(property: 'district', type: 'string'),
            new OA\Property(property: 'street', type: 'string'),
            new OA\Property(property: 'home', type: 'string', nullable: true),
        ])]
        public ?array $address,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'object', properties: [
            new OA\Property(property: 'longitude', type: 'float', example: 69.52412),
            new OA\Property(property: 'latitude', type: 'float', example: 41.31113),
        ])]
        public ?array $location,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 12)]
        public ?int $views,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: UserCarAnnouncement::STATUS_CREATED)]
        public ?string $status,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'Yaratildi')]
        public ?array $statusName,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Ipoteka', 'Naqd', 'Nasiya'])]
        public ?array $priceOptions,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Leather seats', 'Sunroof', 'Bluetooth'])]
        public ?array $details,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Petrol', 'Electric'])]
        public ?array $fuelType,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'number', format: 'float', example: 2.0)]
        public ?float $engineSize,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'V6')]
        public ?string $engineType,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'Automatic')]
        public ?string $transmission,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'Sedan')]
        public ?string $bodyType,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 2020)]
        public ?int $manufacturingYear,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'Red')]
        public ?string $color,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'New')]
        public ?string $state,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 15000)]
        public ?int $drivenKm,
        #[Groups(['admin'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isReposition,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
        #[Groups(['admin'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $sendModerationAt,
        #[Groups(['admin'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $expiredAt,
        #[Groups(['admin'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $stoppedAt,
        #[Groups(['admin'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $deletedAt,
        #[Groups(['admin'])]
        #[OA\Property(type: 'object', ref: new Model(type: UserDto::class))]
        public ?object $user,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'object', ref: new Model(type: ServiceDto::class))]
        public ?object $category,
        #[Groups(['admin'])]
        #[OA\Property(type: 'object', ref: new Model(type: UserDto::class))]
        public ?object $operator,
        #[Groups(['client'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $hasUserAnnouncementAccess,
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
                hasUserAnnouncementAccess: $hasUserAnnouncementAccess,
                userId: null,
                categoryId: null,
                isReposition: null,
                sendModerationAt: null,
                expiredAt: null,
                stoppedAt: null,
                deletedAt: null,
                operator: null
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
                categoryId: $entity->getCategory()->getId(),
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
                operator: UserDto::fromEntity($entity->getOperator()),
                hasUserAnnouncementAccess: false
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
                isReposition: null,
                userId: null,
                categoryId: null,
                serviceId: null,
                user: null,
                category: null,
                sendModerationAt: null,
                expiredAt: null,
                stoppedAt: null,
                deletedAt: null,
                operator: null,
                hasUserAnnouncementAccess: null,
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
                hasUserAnnouncementAccess: null,
                userId: null,
                categoryId: null,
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
