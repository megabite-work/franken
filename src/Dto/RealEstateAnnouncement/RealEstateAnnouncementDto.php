<?php

declare(strict_types=1);

namespace App\Dto\RealEstateAnnouncement;

use App\Dto\Category\CategoryDto;
use App\Dto\User\UserDto;
use App\Entity\CurrencyRate;
use App\Entity\RealEstateAnnouncement;
use Symfony\Component\Serializer\Attribute\Groups;

final readonly class RealEstateAnnouncementDto
{
    public function __construct(
        #[Groups(['client', 'admin'])]
        public int $id = 1,
        #[Groups(['client', 'admin'])]
        public string $slug = 'MI-2500001',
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
        public ?float $area = 0,
        #[Groups(['client', 'admin'])]
        public ?int $views = 0,
        #[Groups(['client', 'admin'])]
        public ?string $status = null,
        #[Groups(['client', 'admin'])]
        public ?array $statusName = null,
        #[Groups(['client', 'admin'])]
        public ?array $surroundingObjects = [],
        #[Groups(['client', 'admin'])]
        public ?array $priceOptions = [],
        #[Groups(['client', 'admin'])]
        public ?array $details = [],
        #[Groups(['client', 'admin'])]
        public ?array $infrastructures = [],
        #[Groups(['client', 'admin'])]
        public ?array $additionalFacility = [],
        #[Groups(['client', 'admin'])]
        public ?string $planningImage = null,
        #[Groups(['client', 'admin'])]
        public ?int $floorCount = 0,
        #[Groups(['client', 'admin'])]
        public ?int $floor = 0,
        #[Groups(['client', 'admin'])]
        public ?int $roomCount = 0,
        #[Groups(['client', 'admin'])]
        public ?int $gateCount = 0,
        #[Groups(['client', 'admin'])]
        public ?float $landArea = 0,
        #[Groups(['client', 'admin'])]
        public ?string $bussinessType = null,
        #[Groups(['client', 'admin'])]
        public ?array $buildingMaterials = [],
        #[Groups(['client', 'admin'])]
        public ?array $buildingStyle = [],
        #[Groups(['client', 'admin'])]
        public ?array $homeDetails = [],
        #[Groups(['client', 'admin'])]
        public ?array $homePlan = [],
        #[Groups(['client', 'admin'])]
        public ?array $equipment = [],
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
        #[Groups(['admin'])]
        public ?object $user = null,
        #[Groups(['client', 'admin'])]
        public ?object $category = null,
        #[Groups(['admin'])]
        public ?object $operator = null,
        #[Groups(['client'])]
        public ?bool $hasUserAnnouncementAccess = null,
    ) {}

    public static function fromEntityFull(?RealEstateAnnouncement $entity, bool $hasUserAnnouncementAccess = false): ?static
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
                hasUserAnnouncementAccess: $hasUserAnnouncementAccess
            )
            : null;
    }

    public static function fromEntityWithCategory(?RealEstateAnnouncement $entity): ?static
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
                category: CategoryDto::fromEntity($entity->getCategory()),
            )
            : null;
    }

    public static function fromEntity(?RealEstateAnnouncement $entity): ?static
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
            )
            : null;
    }

    public static function fromEntities(?array $entities): ?array
    {
        return $entities
            ? \array_map(
                fn (RealEstateAnnouncement $entity) => self::fromEntity($entity),
                $entities,
            )
            : null;
    }
}
