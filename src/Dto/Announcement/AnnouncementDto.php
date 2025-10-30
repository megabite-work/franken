<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Dto\Announcement\AnnouncementForModeratorDto;
use App\Dto\Category\CategoryDto;
use App\Dto\Staff\StaffDto;
use App\Dto\User\UserDto;
use App\Entity\Announcement;
use App\Entity\AttributeCategoryDealType;
use App\Entity\CurrencyRate;
use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use App\Enum\AnnouncementType;
use App\Enum\DealType;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;

final readonly class AnnouncementDto
{
    public function __construct(
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'string', example: 'MI-2500001')]
        public ?string $slug,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'object', properties: [
            new OA\Property(property: CurrencyRate::UZS, type: 'float', example: 1300000),
            new OA\Property(property: CurrencyRate::USD, type: 'float', example: 100),
        ])]
        public ?array $price,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'string', example: CurrencyRate::UZS)]
        public ?string $currency,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(
            type: 'array',
            items: new OA\Items(type: 'object', properties: [
                new OA\Property(property: 'subtype', type: 'string', nullable: false, description: 'Type of the image', example: 'main', enum: ['main', 'room', 'other']),
                new OA\Property(property: 'url', type: 'string', format: 'uri', description: 'URL of the image', example: 'https://example.com/image.jpg'),
                new OA\Property(property: 'title', type: 'string', nullable: true, description: 'Title of the image', example: 'Main Image'),
            ]),
        )]
        public ?array $images,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(
            type: 'array',
            items: new OA\Items(type: 'object', properties: [
                new OA\Property(property: 'subtype', type: 'string', nullable: true, description: 'Type of the video', example: 'main', enum: ['main', 'room', 'other']),
                new OA\Property(property: 'url', type: 'string', format: 'uri', description: 'URL of the video', example: 'https://example.com/video.mp4'),
                new OA\Property(property: 'title', type: 'string', nullable: true, description: 'Title of the video', example: 'Main video'),
            ])
        )]
        public ?array $videos,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'object', properties: [
            new OA\Property(property: 'region', type: 'string'),
            new OA\Property(property: 'district', type: 'string'),
            new OA\Property(property: 'street', type: 'string'),
            new OA\Property(property: 'home', type: 'string', nullable: true),
        ])]
        public ?array $address,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'object', properties: [
            new OA\Property(property: 'longitude', type: 'float', example: 69.52412),
            new OA\Property(property: 'latitude', type: 'float', example: 41.31113),
        ])]
        public ?array $location,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'integer', example: 12)]
        public ?int $views,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'string', example: RealEstateAnnouncement::STATUS_CREATED)]
        public ?string $status,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'string', example: 'Yaratildi')]
        public ?string $statusName,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Ipoteka', 'Naqd', 'Nasiya'])]
        public ?array $priceOptions,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['1998-yil qurilgan', 'Lift mavjud'])]
        public ?array $details,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
        #[Groups(['admin', 'car', 'estate'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $sendModerationAt,
        #[Groups(['admin', 'car', 'estate'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $acceptedAt,
        #[Groups(['admin', 'car', 'client', 'estate'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $expiredAt,
        #[Groups(['admin', 'car', 'estate'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $topExpiredAt,
        #[Groups(['admin', 'car', 'estate'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $stoppedAt,
        #[Groups(['admin', 'car', 'estate'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $deletedAt,
        #[Groups(['admin', 'car', 'estate', 'client'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $reactivationAt,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'integer', example: 12)]
        public ?int $usageDays,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'integer', example: 12)]
        public ?int $allowedDays,
        #[Groups(['admin', 'car', 'estate'])]
        #[OA\Property(type: 'object', ref: new Model(type: UserDto::class))]
        public ?object $user,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'string', enum: DealType::class)]
        public ?DealType $dealType,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'object', ref: new Model(type: CategoryDto::class))]
        public ?object $category,
        #[Groups(['admin', 'car', 'estate'])]
        #[OA\Property(type: 'object', ref: new Model(type: StaffDto::class))]
        public ?object $moderator,
        #[Groups(['admin', 'car', 'estate'])]
        #[OA\Property(type: 'string', enum: AnnouncementType::class)]
        public ?AnnouncementType $type,
        #[Groups(['estate', 'car', 'client'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $hasUserAnnouncementAccess,
        #[Groups(['estate', 'car', 'client'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isFavorite,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'object', ref: new Model(type: AnnouncementHistoryDto::class)))]
        public ?array $histories,
        #[Groups(['estate', 'car', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'object', ref: new Model(type: AnnouncementHistoryDto::class)))]
        public ?array $moderationHistories,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'integer', example: 100)]
        public ?int $accessCount,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[OA\Property(type: 'integer', example: 100)]
        public ?float $percentage,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 100)]
        public ?float $avgPercentage,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'float', example: 100.5)]
        public ?float $area,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'float', example: 100.25)]
        public ?float $landArea,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['School', 'Metro', 'Park'])]
        public ?array $surroundingObjects,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ["Elektr ta'minoti", "Gaz ta'minoti"])]
        public ?array $infrastructures,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Shahsiy avtoturargoh', "Bolalar o'yingohi"])]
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
        #[Groups(['client'])]
        #[OA\Property(type: 'float', example: 1000)]
        public ?float $reservedAmount,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'integer', example: 2)]
        public ?int $gateCount,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'Office')]
        public ?string $bussinessType,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Keramika', "G'isht", 'Gazoblok'])]
        public ?array $buildingMaterials,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Klassik', 'Modern'])]
        public ?array $buildingStyle,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Torets', 'Balkon', 'Studiya'])]
        public ?array $homeDetails,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Lift mavjud', 'Garaj'])]
        public ?array $houseDetails,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['2 ta mehmonxona', '1 ta oshxona', '1 ta balkon', '1 ta torets'])]
        public ?array $homePlan,
        #[Groups(['client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Remonttalab', 'mebelsiz'])]
        public ?array $equipment,
        #[Groups(['car', 'client', 'admin'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Petrol', 'Electric'])]
        public ?array $fuelType,
        #[Groups(['car', 'client', 'admin'])]
        #[OA\Property(type: 'number', format: 'float', example: 2.0)]
        public ?float $engineSize,
        #[Groups(['car', 'client', 'admin'])]
        #[OA\Property(type: 'string', example: 'V6')]
        public ?string $engineType,
        #[Groups(['car', 'client', 'admin'])]
        #[OA\Property(type: 'string', example: 'Automatic')]
        public ?string $transmission,
        #[Groups(['car', 'client', 'admin'])]
        #[OA\Property(type: 'string', example: 'Sedan')]
        public ?string $bodyType,
        #[Groups(['car', 'client', 'admin'])]
        #[OA\Property(type: 'integer', example: 2020)]
        public ?int $manufacturingYear,
        #[Groups(['car', 'client', 'admin'])]
        #[OA\Property(type: 'string', example: 'Red')]
        public ?string $color,
        #[Groups(['car', 'client', 'admin'])]
        #[OA\Property(type: 'string', example: 'New')]
        public ?string $state,
        #[Groups(['car', 'client', 'admin'])]
        #[OA\Property(type: 'integer', example: 15000)]
        public ?int $drivenKm,
        #[Groups(['admin', 'car', 'estate'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isReposition = null,
        #[Groups(['admin', 'car', 'estate'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isFrozen = null,
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: [])]
        public ?array $attributes = null,
    ) {}

    public static function forListAction(?Announcement $entity): ?static
    {
        return match (true) {
            $entity instanceof RealEstateAnnouncement => self::forEstateListAction($entity),
            $entity instanceof UserCarAnnouncement => self::forCarListAction($entity),
            default => null,
        };
    }

    public static function forShowAction(?Announcement $entity): ?static
    {
        return match (true) {
            $entity instanceof RealEstateAnnouncement => self::forEstateShowAction($entity),
            $entity instanceof UserCarAnnouncement => self::forCarShowAction($entity),
            default => null,
        };
    }

    public static function forEstateListAction(?RealEstateAnnouncement $entity): ?static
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
                acceptedAt: $entity->getAcceptedAt(),
                isFavorite: $entity->isFavorite(),
                area: $entity->getArea(),
                floorCount: $entity->getFloorCount(),
                floor: $entity->getFloor(),
                roomCount: $entity->getRoomCount(),
                category: CategoryDto::fromEntity($entity->getCategory()),
                percentage: $entity->getPercentage(),
                accessCount: $entity->getAnnouncementAccesses()->count(),
                type: $entity->getType(),
                dealType: $entity->getDealType(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                expiredAt: $entity->getExpiredAt(),
                reservedAmount: $entity->getReservedAmount(),
                avgPercentage: $entity->getAvg(),
                stoppedAt: $entity->getStoppedAt(),
                reactivationAt: $entity->getReactivationAt(),
                usageDays: $entity->getUsageDays(),
                allowedDays: $entity->getAllowedDays(),
                surroundingObjects: null,
                priceOptions: null,
                details: null,
                infrastructures: null,
                additionalFacility: null,
                planningImage: null,
                gateCount: null,
                landArea: null,
                bussinessType: null,
                buildingMaterials: null,
                buildingStyle: null,
                homeDetails: null,
                houseDetails: null,
                homePlan: null,
                equipment: null,
                createdAt: null,
                user: null,
                hasUserAnnouncementAccess: null,
                moderator: null,
                sendModerationAt: null,
                topExpiredAt: null,
                deletedAt: null,
                fuelType: null,
                engineSize: null,
                engineType: null,
                transmission: null,
                bodyType: null,
                manufacturingYear: null,
                color: null,
                state: null,
                drivenKm: null,
                histories: null,
                moderationHistories: null,
            )
            : null;
    }

    public static function forCarListAction(?UserCarAnnouncement $entity): ?static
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
                acceptedAt: $entity->getAcceptedAt(),
                isFavorite: $entity->isFavorite(),
                fuelType: $entity->getFuelType(),
                engineSize: $entity->getEngineSize(),
                engineType: $entity->getEngineType(),
                transmission: $entity->getTransmission(),
                bodyType: $entity->getBodyType(),
                manufacturingYear: $entity->getManufacturingYear(),
                color: $entity->getColor(),
                state: $entity->getState(),
                drivenKm: $entity->getDrivenKm(),
                category: CategoryDto::fromEntity($entity->getCategory()),
                percentage: $entity->getPercentage(),
                accessCount: $entity->getAnnouncementAccesses()->count(),
                type: $entity->getType(),
                dealType: $entity->getDealType(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                expiredAt: $entity->getExpiredAt(),
                reservedAmount: $entity->getReservedAmount(),
                avgPercentage: $entity->getAvg(),
                stoppedAt: $entity->getStoppedAt(),
                reactivationAt: $entity->getReactivationAt(),
                usageDays: $entity->getUsageDays(),
                allowedDays: $entity->getAllowedDays(),
                area: null,
                floorCount: null,
                floor: null,
                roomCount: null,
                surroundingObjects: null,
                infrastructures: null,
                additionalFacility: null,
                planningImage: null,
                gateCount: null,
                landArea: null,
                bussinessType: null,
                buildingMaterials: null,
                buildingStyle: null,
                homeDetails: null,
                houseDetails: null,
                homePlan: null,
                equipment: null,
                priceOptions: null,
                details: null,
                hasUserAnnouncementAccess: null,
                user: null,
                moderator: null,
                createdAt: null,
                sendModerationAt: null,
                topExpiredAt: null,
                deletedAt: null,
                histories: null,
                moderationHistories: null,
            )
            : null;
    }

    public static function forEstateShowAction(?RealEstateAnnouncement $entity): ?static
    {
        $attributes = ['main' => [], 'additional' => [], 'location' => [], 'price' => []];
        $entity->getCategory()
            ->getAttributeCategoryDealTypes()
            ->map(
                function (AttributeCategoryDealType $acdt) use (&$attributes, $entity) {
                    $key = $acdt->getAttribute()->getKey();
                    $getter = self::propertyToGetter($acdt->getAttribute()->getKey());
                    $attributes[$acdt->getViewType()][$key] = $entity->$getter();
                }
            );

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
                acceptedAt: $entity->getAcceptedAt(),
                isFavorite: $entity->isFavorite(),
                hasUserAnnouncementAccess: $entity->hasUserAnnouncementAccess(),
                priceOptions: $entity->getPriceOptions(),
                details: $entity->getDetails(),
                area: $entity->getArea(),
                surroundingObjects: $entity->getSurroundingObjects(),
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
                houseDetails: $entity->getHouseDetails(),
                homePlan: $entity->getHomePlan(),
                equipment: $entity->getEquipment(),
                category: CategoryDto::fromEntity($entity->getCategory()),
                user: UserDto::forShowContact($entity->getUser()),
                percentage: $entity->getPercentage(),
                accessCount: $entity->getAnnouncementAccesses()->count(),
                type: $entity->getType(),
                dealType: $entity->getDealType(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                sendModerationAt: $entity->getSendModerationAt(),
                expiredAt: $entity->getExpiredAt(),
                reservedAmount: $entity->getReservedAmount(),
                reactivationAt: $entity->getReactivationAt(),
                usageDays: $entity->getUsageDays(),
                allowedDays: $entity->getAllowedDays(),
                topExpiredAt: $entity->getTopExpiredAt(),
                isFrozen: $entity->isFrozen(),
                moderationHistories: AnnouncementForModeratorDto::fromCollection($entity->getModerationHistories()),
                histories: AnnouncementHistoryDto::fromCollection($entity->getHistories()),
                avgPercentage: null,
                createdAt: null,
                moderator: null,
                stoppedAt: null,
                deletedAt: null,
                fuelType: null,
                engineSize: null,
                engineType: null,
                transmission: null,
                bodyType: null,
                manufacturingYear: null,
                color: null,
                state: null,
                drivenKm: null,
                attributes: $attributes,
                // attributes: [
                //     'price_options' => $entity->getPriceOptions(),
                //     'details' => $entity->getDetails(),
                //     'surrounding_objects' => $entity->getSurroundingObjects(),
                //     'infrastructures' => $entity->getInfrastructures(),
                //     'additional_facility' => $entity->getAdditionalFacility(),
                //     'floor_count' => $entity->getFloorCount(),
                //     'floor' => $entity->getFloor(),
                //     'room_count' => $entity->getRoomCount(),
                //     'gate_count' => $entity->getGateCount(),
                //     'bussiness_type' => $entity->getBussinessType(),
                //     'building_materials' => $entity->getBuildingMaterials(),
                //     'building_style' => $entity->getBuildingStyle(),
                //     'home_details' => $entity->getHomeDetails(),
                //     'house_details' => $entity->getHouseDetails(),
                //     'home_plan' => $entity->getHomePlan(),
                //     'equipment' => $entity->getEquipment(),
                // ]
            )
            : null;
    }

    public static function forCarShowAction(?UserCarAnnouncement $entity): ?static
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
                acceptedAt: $entity->getAcceptedAt(),
                isFavorite: $entity->isFavorite(),
                hasUserAnnouncementAccess: $entity->hasUserAnnouncementAccess(),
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
                category: CategoryDto::fromEntity($entity->getCategory()),
                user: UserDto::forShowContact($entity->getUser()),
                percentage: $entity->getPercentage(),
                accessCount: $entity->getAnnouncementAccesses()->count(),
                type: $entity->getType(),
                dealType: $entity->getDealType(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                expiredAt: $entity->getExpiredAt(),
                reservedAmount: $entity->getReservedAmount(),
                reactivationAt: $entity->getReactivationAt(),
                usageDays: $entity->getUsageDays(),
                allowedDays: $entity->getAllowedDays(),
                topExpiredAt: $entity->getTopExpiredAt(),
                isFrozen: $entity->isFrozen(),
                moderationHistories: AnnouncementForModeratorDto::fromCollection($entity->getModerationHistories()),
                histories: AnnouncementHistoryDto::fromCollection($entity->getHistories()),
                avgPercentage: null,
                area: null,
                surroundingObjects: null,
                infrastructures: null,
                additionalFacility: null,
                planningImage: null,
                floorCount: null,
                floor: null,
                roomCount: null,
                gateCount: null,
                landArea: null,
                bussinessType: null,
                buildingMaterials: null,
                buildingStyle: null,
                homeDetails: null,
                houseDetails: null,
                homePlan: null,
                equipment: null,
                createdAt: null,
                moderator: null,
                sendModerationAt: null,
                stoppedAt: null,
                deletedAt: null,
            )
            : null;
    }

    public static function forDashboard(?Announcement $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                slug: $entity->getSlug(),
                address: $entity->getAddress(),
                user: UserDto::fromEntity($entity->getUser()),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                sendModerationAt: $entity->getSendModerationAt(),
                expiredAt: $entity->getExpiredAt(),
                topExpiredAt: $entity->getTopExpiredAt(),
                stoppedAt: $entity->getStoppedAt(),
                deletedAt: $entity->getDeletedAt(),
                category: CategoryDto::fromEntityWithParent($entity->getCategory()),
                dealType: $entity->getDealType(),
                moderator: StaffDto::forAnnouncement($entity->getModerator()),
                histories: AnnouncementHistoryDto::fromEntities($entity->getHistories()->toArray()),
                percentage: $entity->getPercentage(),
                accessCount: $entity->getAnnouncementAccesses()->count(),
                type: $entity->getType(),
                createdAt: $entity->getCreatedAt(),
                reactivationAt: $entity->getReactivationAt(),
                usageDays: $entity->getUsageDays(),
                allowedDays: $entity->getAllowedDays(),
                isFrozen: $entity->isFrozen(),
                avgPercentage: null,
                reservedAmount: null,
                price: null,
                currency: null,
                images: null,
                videos: null,
                location: null,
                area: null,
                views: null,
                surroundingObjects: null,
                priceOptions: null,
                details: null,
                infrastructures: null,
                additionalFacility: null,
                planningImage: null,
                floorCount: null,
                floor: null,
                roomCount: null,
                gateCount: null,
                landArea: null,
                bussinessType: null,
                buildingMaterials: null,
                buildingStyle: null,
                homeDetails: null,
                houseDetails: null,
                homePlan: null,
                equipment: null,
                acceptedAt: null,
                hasUserAnnouncementAccess: null,
                isFavorite: null,
                fuelType: null,
                engineSize: null,
                engineType: null,
                transmission: null,
                bodyType: null,
                manufacturingYear: null,
                color: null,
                state: null,
                drivenKm: null,
                moderationHistories: null,
            )
            : null;
    }

    public static function forDashboardShowdAction(?Announcement $entity): ?static
    {
        return match (true) {
            $entity instanceof RealEstateAnnouncement => self::forEstateDashboardShowAction($entity),
            $entity instanceof UserCarAnnouncement => self::forCarDashboardShowAction($entity),
            default => null,
        };
    }

    public static function forEstateDashboardShowAction(?RealEstateAnnouncement $entity): ?static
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
                acceptedAt: $entity->getAcceptedAt(),
                isFavorite: $entity->isFavorite(),
                hasUserAnnouncementAccess: $entity->hasUserAnnouncementAccess(),
                priceOptions: $entity->getPriceOptions(),
                details: $entity->getDetails(),
                area: $entity->getArea(),
                surroundingObjects: $entity->getSurroundingObjects(),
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
                houseDetails: $entity->getHouseDetails(),
                homePlan: $entity->getHomePlan(),
                equipment: $entity->getEquipment(),
                category: CategoryDto::fromEntity($entity->getCategory()),
                user: UserDto::forShowContact($entity->getUser()),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                createdAt: $entity->getCreatedAt(),
                sendModerationAt: $entity->getSendModerationAt(),
                expiredAt: $entity->getExpiredAt(),
                topExpiredAt: $entity->getTopExpiredAt(),
                stoppedAt: $entity->getStoppedAt(),
                deletedAt: $entity->getDeletedAt(),
                histories: AnnouncementHistoryDto::fromEntities($entity->getHistories()->toArray()),
                percentage: $entity->getPercentage(),
                accessCount: $entity->getAnnouncementAccesses()->count(),
                type: $entity->getType(),
                dealType: $entity->getDealType(),
                avgPercentage: $entity->getAvg(),
                reactivationAt: $entity->getReactivationAt(),
                usageDays: $entity->getUsageDays(),
                allowedDays: $entity->getAllowedDays(),
                isFrozen: $entity->isFrozen(),
                moderationHistories: AnnouncementForModeratorDto::fromCollection($entity->getModerationHistories()),
                reservedAmount: null,
                moderator: null,
                fuelType: null,
                engineSize: null,
                engineType: null,
                transmission: null,
                bodyType: null,
                manufacturingYear: null,
                color: null,
                state: null,
                drivenKm: null,
            )
            : null;
    }

    public static function forCarDashboardShowAction(?UserCarAnnouncement $entity): ?static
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
                acceptedAt: $entity->getAcceptedAt(),
                isFavorite: $entity->isFavorite(),
                hasUserAnnouncementAccess: $entity->hasUserAnnouncementAccess(),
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
                category: CategoryDto::fromEntity($entity->getCategory()),
                user: UserDto::forShowContact($entity->getUser()),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                createdAt: $entity->getCreatedAt(),
                sendModerationAt: $entity->getSendModerationAt(),
                expiredAt: $entity->getExpiredAt(),
                topExpiredAt: $entity->getTopExpiredAt(),
                stoppedAt: $entity->getStoppedAt(),
                deletedAt: $entity->getDeletedAt(),
                histories: AnnouncementHistoryDto::fromEntities($entity->getHistories()->toArray()),
                percentage: $entity->getPercentage(),
                accessCount: $entity->getAnnouncementAccesses()->count(),
                type: $entity->getType(),
                dealType: $entity->getDealType(),
                avgPercentage: $entity->getAvg(),
                reactivationAt: $entity->getReactivationAt(),
                usageDays: $entity->getUsageDays(),
                allowedDays: $entity->getAllowedDays(),
                isFrozen: $entity->isFrozen(),
                moderationHistories: AnnouncementForModeratorDto::fromCollection($entity->getModerationHistories()),
                area: null,
                reservedAmount: null,
                surroundingObjects: null,
                infrastructures: null,
                additionalFacility: null,
                planningImage: null,
                floorCount: null,
                floor: null,
                roomCount: null,
                gateCount: null,
                landArea: null,
                bussinessType: null,
                buildingMaterials: null,
                buildingStyle: null,
                homeDetails: null,
                houseDetails: null,
                homePlan: null,
                equipment: null,
                moderator: null,
            )
            : null;
    }

    public static function forModerator(?Announcement $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                slug: $entity->getSlug(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                sendModerationAt: $entity->getSendModerationAt(),
                expiredAt: $entity->getExpiredAt(),
                topExpiredAt: $entity->getTopExpiredAt(),
                stoppedAt: $entity->getStoppedAt(),
                deletedAt: $entity->getDeletedAt(),
                dealType: $entity->getDealType(),
                type: $entity->getType(),
                acceptedAt: $entity->getAcceptedAt(),
                reactivationAt: $entity->getReactivationAt(),
                usageDays: $entity->getUsageDays(),
                allowedDays: $entity->getAllowedDays(),
                isFrozen: $entity->isFrozen(),
                moderationHistories: AnnouncementForModeratorDto::fromCollection($entity->getModerationHistories()),
                avgPercentage: null,
                address: null,
                user: null,
                reservedAmount: null,
                category: null,
                moderator: null,
                histories: null,
                percentage: null,
                accessCount: null,
                price: null,
                currency: null,
                images: null,
                videos: null,
                location: null,
                area: null,
                views: null,
                surroundingObjects: null,
                priceOptions: null,
                details: null,
                infrastructures: null,
                additionalFacility: null,
                planningImage: null,
                floorCount: null,
                floor: null,
                roomCount: null,
                gateCount: null,
                landArea: null,
                bussinessType: null,
                buildingMaterials: null,
                buildingStyle: null,
                homeDetails: null,
                houseDetails: null,
                homePlan: null,
                equipment: null,
                createdAt: null,
                hasUserAnnouncementAccess: null,
                isFavorite: null,
                fuelType: null,
                engineSize: null,
                engineType: null,
                transmission: null,
                bodyType: null,
                manufacturingYear: null,
                color: null,
                state: null,
                drivenKm: null,
            )
            : null;
    }

    public static function forCustomer(?Announcement $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                slug: $entity->getSlug(),
                createdAt: $entity->getCreatedAt(),
                sendModerationAt: $entity->getSendModerationAt(),
                reactivationAt: $entity->getReactivationAt(),
                usageDays: $entity->getUsageDays(),
                allowedDays: $entity->getAllowedDays(),
                avgPercentage: null,
                address: null,
                user: null,
                status: null,
                statusName: null,
                expiredAt: null,
                topExpiredAt: null,
                stoppedAt: null,
                deletedAt: null,
                reservedAmount: null,
                category: null,
                dealType: null,
                moderator: null,
                histories: null,
                percentage: null,
                accessCount: null,
                type: null,
                price: null,
                currency: null,
                images: null,
                videos: null,
                location: null,
                area: null,
                views: null,
                surroundingObjects: null,
                priceOptions: null,
                details: null,
                infrastructures: null,
                additionalFacility: null,
                planningImage: null,
                floorCount: null,
                floor: null,
                roomCount: null,
                gateCount: null,
                landArea: null,
                bussinessType: null,
                buildingMaterials: null,
                buildingStyle: null,
                homeDetails: null,
                houseDetails: null,
                homePlan: null,
                equipment: null,
                acceptedAt: null,
                hasUserAnnouncementAccess: null,
                isFavorite: null,
                fuelType: null,
                engineSize: null,
                engineType: null,
                transmission: null,
                bodyType: null,
                manufacturingYear: null,
                color: null,
                state: null,
                drivenKm: null,
                moderationHistories: null,
            )
            : null;
    }

    public static function fromArrayCustomer(array $data): array
    {
        return array_values(
            array_filter(
                array_map(
                    fn(Announcement $item) => self::forCustomer($item),
                    $data
                )
            )
        );
    }

    private static function propertyToGetter(string $property): string
    {
        $camel = str_replace('_', ' ', $property);
        $camel = ucwords($camel);
        $camel = str_replace(' ', '', $camel);

        return 'get' . $camel;
    }
}
