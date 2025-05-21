<?php

declare(strict_types=1);

namespace App\Dto\RealEstateAnnouncement;

use App\Dto\Category\CategoryDto;
use App\Dto\Service\ServiceDto;
use App\Dto\User\UserDto;
use App\Entity\CurrencyRate;
use App\Entity\RealEstateAnnouncement;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;

final readonly class RealEstateAnnouncementDto
{
    public function __construct(
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'MI-2500001')]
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
        #[OA\Property(
            type: 'object',
            properties: [
                new OA\Property(property: 'main', type: 'array', items: new OA\Items(type: 'object', properties: [
                    new OA\Property(property: 'url', type: 'string', format: 'uri', example: 'https://example.com/image.jpg'),
                    new OA\Property(property: 'title', type: 'string', nullable: true, example: 'Main Image'),
                ])),
                new OA\Property(property: 'main_rooms', type: 'array', items: new OA\Items(type: 'object', properties: [
                    new OA\Property(property: 'url', type: 'string', format: 'uri', example: 'https://example.com/image.jpg'),
                    new OA\Property(property: 'title', type: 'string', nullable: true, example: 'Room Image'),
                ])),
                new OA\Property(property: 'other', type: 'array', items: new OA\Items(type: 'object', properties: [
                    new OA\Property(property: 'url', type: 'string', format: 'uri', example: 'https://example.com/image.jpg'),
                    new OA\Property(property: 'title', type: 'string', nullable: true, example: 'Other Image'),
                ])),
            ]
        )]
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
        #[OA\Property(type: 'float', example: 100.5)]
        public ?float $area,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'float', example: 100.25)]
        public ?float $landArea,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 12)]
        public ?int $views,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: RealEstateAnnouncement::STATUS_CREATED)]
        public ?string $status,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'Yaratildi')]
        public ?array $statusName,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['School', 'Metro', 'Park'])]
        public ?array $surroundingObjects,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Ipoteka', 'Naqd', 'Nasiya'])]
        public ?array $priceOptions,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ["1998-yil qurilgan", "Lift mavjud"])]
        public ?array $details,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ["Elektr ta'minoti", "Gaz ta'minoti"])]
        public ?array $infrastructures,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ["Shahsiy avtoturargoh", "Bolalar o'yingohi"])]
        public ?array $additionalFacility,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', format: 'uri', example: 'https://example.com/planning-image.jpg')]
        public ?string $planningImage,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 10)]
        public ?int $floorCount,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 10)]
        public ?int $floor,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 3)]
        public ?int $roomCount,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 2)]
        public ?int $gateCount,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'Office')]
        public ?string $bussinessType,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Keramika', "G'isht", "Gazoblok"])]
        public ?array $buildingMaterials,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Klassik', 'Modern'])]
        public ?array $buildingStyle,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ["Torets", "Balkon", "Studiya"])]
        public ?array $homeDetails,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ["2 ta mehmonxona", "1 ta oshxona", "1 ta balkon", "1 ta torets"])]
        public ?array $homePlan,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Remonttalab', 'mebelsiz'])]
        public ?array $equipment,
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
        #[Groups(['client'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isFavorite,
    ) {}

    public static function fromEntityFull(?RealEstateAnnouncement $entity): ?static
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
                area: $entity->getArea(),
                views: $entity->getViews(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                surroundingObjects: $entity->getSurroundingObjects(),
                priceOptions: $entity->getPriceOptions(),
                details: $entity->getDetails(),
                infrastructures: $entity->getInfrastructures(),
                additionalFacility: $entity->getAdditionalFacility(),
                planningImage: $entity->getPlanningImage(),
                floorCount: $entity->getFloorCount(),
                floor: $entity->getFloor(),
                roomCount: $entity->getRoomCount(),
                gateCount: $entity->getGateCount(),
                landArea: $entity->getLandArea(),
                bussinessType: $entity->getBussinessType(),
                buildingMaterials: $entity->getBuildingMaterials(),
                buildingStyle: $entity->getBuildingStyle(),
                homeDetails: $entity->getHomeDetails(),
                homePlan: $entity->getHomePlan(),
                equipment: $entity->getEquipment(),
                createdAt: $entity->getCreatedAt(),
                user: UserDto::fromEntity($entity->getUser()),
                category: CategoryDto::fromEntity($entity->getCategory()),
                hasUserAnnouncementAccess: $entity->hasUserAnnouncementAccess(),
                isFavorite: $entity->isFavorite(),
                userId: null,
                operator: null,
                categoryId: null,
                isReposition: null,
                sendModerationAt: null,
                expiredAt: null,
                stoppedAt: null,
                deletedAt: null,
            )
            : null;
    }

    public static function fromEntity(?RealEstateAnnouncement $entity): ?static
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
                area: $entity->getArea(),
                views: $entity->getViews(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                surroundingObjects: $entity->getSurroundingObjects(),
                priceOptions: $entity->getPriceOptions(),
                details: $entity->getDetails(),
                infrastructures: $entity->getInfrastructures(),
                additionalFacility: $entity->getAdditionalFacility(),
                planningImage: $entity->getPlanningImage(),
                floorCount: $entity->getFloorCount(),
                floor: $entity->getFloor(),
                roomCount: $entity->getRoomCount(),
                gateCount: $entity->getGateCount(),
                landArea: $entity->getLandArea(),
                bussinessType: $entity->getBussinessType(),
                buildingMaterials: $entity->getBuildingMaterials(),
                buildingStyle: $entity->getBuildingStyle(),
                homeDetails: $entity->getHomeDetails(),
                homePlan: $entity->getHomePlan(),
                equipment: $entity->getEquipment(),
                createdAt: $entity->getCreatedAt(),
                operator: null,
                categoryId: null,
                isReposition: null,
                sendModerationAt: null,
                expiredAt: null,
                stoppedAt: null,
                deletedAt: null,
                hasUserAnnouncementAccess: null,
                isFavorite: $entity->isFavorite(),
                user: null,
                category: CategoryDto::fromEntity($entity->getCategory()),
                serviceId: null,
                userId: null,
            )
            : null;
    }

    public static function forDashboard(?RealEstateAnnouncement $entity): ?static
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
                area: $entity->getArea(),
                views: $entity->getViews(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                surroundingObjects: $entity->getSurroundingObjects(),
                priceOptions: $entity->getPriceOptions(),
                details: $entity->getDetails(),
                infrastructures: $entity->getInfrastructures(),
                additionalFacility: $entity->getAdditionalFacility(),
                planningImage: $entity->getPlanningImage(),
                floorCount: $entity->getFloorCount(),
                floor: $entity->getFloor(),
                roomCount: $entity->getRoomCount(),
                gateCount: $entity->getGateCount(),
                landArea: $entity->getLandArea(),
                bussinessType: $entity->getBussinessType(),
                buildingMaterials: $entity->getBuildingMaterials(),
                buildingStyle: $entity->getBuildingStyle(),
                homeDetails: $entity->getHomeDetails(),
                homePlan: $entity->getHomePlan(),
                equipment: $entity->getEquipment(),
                isReposition: $entity->getIsReposition(),
                createdAt: $entity->getCreatedAt(),
                sendModerationAt: $entity->getSendModerationAt(),
                expiredAt: $entity->getExpiredAt(),
                stoppedAt: $entity->getStoppedAt(),
                deletedAt: $entity->getDeletedAt(),
                user: UserDto::fromEntity($entity->getUser()),
                category: CategoryDto::fromEntity($entity->getCategory()),
                operator: UserDto::fromOperator($entity->getOperator()),
                categoryId: null,
                hasUserAnnouncementAccess: null,
                isFavorite: null,
                userId: null,
            )
            : null;
    }

    public static function fromEntities(?array $entities): ?array
    {
        return $entities
            ? \array_map(
                fn(RealEstateAnnouncement $entity) => self::fromEntity($entity),
                $entities,
            )
            : null;
    }
}
