<?php

declare(strict_types=1);

namespace App\Dto\RealEstateAnnouncement;

use App\Dto\Category\CategoryDto;
use App\Dto\User\UserDto;
use App\Entity\RealEstateAnnouncement;

final readonly class RealEstateAnnouncementDto
{
    public function __construct(
        public int $id = 1,
        public string $slug = 'MI-2500001',
        public ?int $userId = null,
        public ?int $categoryId = null,
        public ?int $serviceId = null,
        public float $price = 0,
        public ?array $images = [],
        public ?array $videos = [],
        public ?array $address = [],
        public ?float $area = 0,
        public ?int $views = 0,
        public ?string $status = null,
        public ?array $statusName = null,
        public ?array $surroundingObjects = [],
        public ?array $priceOptions = [],
        public ?array $details = [],
        public ?array $infrastructures = [],
        public ?array $additionalDetails = [],
        public ?array $additionalFacility = [],
        public ?string $planningImage = null,
        public ?int $floorCount = 0,
        public ?int $floor = 0,
        public ?int $roomCount = 0,
        public ?int $gateCount = 0,
        public ?float $landArea = 0,
        public ?string $bussinessType = null,
        public ?array $buildingMaterials = [],
        public ?array $buildingStyle = [],
        public ?array $homeDetails = [],
        public ?array $homePlan = [],
        public ?array $equipment = [],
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

    public static function fromEntityFull(?RealEstateAnnouncement $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                serviceId: $entity->getService()->getId(),
                price: $entity->getPrice(),
                images: $entity->getImages(),
                videos: $entity->getVideos(),
                address: $entity->getAddress(),
                area: $entity->getArea(),
                views: $entity->getViews(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                surroundingObjects: $entity->getSurroundingObjects(),
                priceOptions: $entity->getPriceOptions(),
                details: $entity->getDetails(),
                infrastructures: $entity->getInfrastructures(),
                additionalDetails: $entity->getAdditionalDetails(),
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

    public static function fromEntityWithCategory(?RealEstateAnnouncement $entity): ?static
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
                area: $entity->getArea(),
                views: $entity->getViews(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                surroundingObjects: $entity->getSurroundingObjects(),
                priceOptions: $entity->getPriceOptions(),
                details: $entity->getDetails(),
                infrastructures: $entity->getInfrastructures(),
                additionalDetails: $entity->getAdditionalDetails(),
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
                category: CategoryDto::fromEntity($entity->getCategory()),
            )
            : null;
    }

    public static function fromEntity(?RealEstateAnnouncement $entity): ?static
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
                area: $entity->getArea(),
                views: $entity->getViews(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                surroundingObjects: $entity->getSurroundingObjects(),
                priceOptions: $entity->getPriceOptions(),
                details: $entity->getDetails(),
                infrastructures: $entity->getInfrastructures(),
                additionalDetails: $entity->getAdditionalDetails(),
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
            )
            : null;
    }
}
