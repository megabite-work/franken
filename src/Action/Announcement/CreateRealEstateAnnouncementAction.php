<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Action\CurrencyRate\ConvertAnnouncementPriceAction;
use App\Action\File\AssignFileToTargetAction;
use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Announcement\RealEstateAnnouncementRequestDto;
use App\Entity\Category;
use App\Entity\RealEstate;
use App\Entity\RealEstateAnnouncement;
use App\Entity\User;
use App\Enum\DealType;
use Doctrine\ORM\EntityManagerInterface;

final class CreateRealEstateAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private ConvertAnnouncementPriceAction $convertAnnouncementPriceAction,
        private AssignFileToTargetAction $assignFileToTargetAction,
    ) {
    }

    public function __invoke(RealEstateAnnouncementRequestDto $dto, User $user): AnnouncementDto
    {
        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $realEstate = $this->em->getReference(RealEstate::class, $dto->realEstateId);
        /**
         * @var RealEstateAnnouncement $announcement
         */
        $announcement = (new RealEstateAnnouncement())
            ->setPrice(($this->convertAnnouncementPriceAction)($dto->price, $dto->currency))
            ->setCurrency($dto->currency)
            ->setAdditionalFacility($dto->additionalFacility)
            ->setAddress($dto->address)
            ->setLocation($dto->location)
            ->setArea($dto->area)
            ->setBuildingMaterials($dto->buildingMaterials)
            ->setBuildingStyle($dto->buildingStyle)
            ->setRealEstate($realEstate)
            ->setBussinessType($dto->bussinessType)
            ->setDetails($dto->details)
            ->setInfrastructures($dto->infrastructures)
            ->setPriceOptions($dto->priceOptions)
            ->setSurroundingObjects($dto->surroundingObjects)
            ->setVideos($dto->videos)
            ->setImages($dto->images)
            ->setEquipment($dto->equipment)
            ->setFloor($dto->floor)
            ->setRoomCount($dto->roomCount)
            ->setFloorCount($dto->floorCount)
            ->setGateCount($dto->gateCount)
            ->setPlanningImage($dto->planningImage)
            ->setHomeDetails($dto->homeDetails)
            ->setHomePlan($dto->homePlan)
            ->setLandArea($dto->landArea)
            ->setCategory($category)
            ->setDealType(DealType::from($dto->dealType))
            ->setUser($user)
            ->setSlug(DealType::from($dto->dealType), RealEstateAnnouncement::SLUG_KEY);
        $this->em->persist($announcement);
        $this->em->flush();

        $files = array_merge($dto->images ?? [], $dto->videos ?? []);
        ($this->assignFileToTargetAction)($files, $announcement);

        return AnnouncementDto::forShowAction($announcement);
    }
}
