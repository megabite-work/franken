<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Action\CurrencyRate\ConvertAnnouncementPriceAction;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementRequestDto;
use App\Entity\AnnouncementHistory;
use App\Repository\RealEstateAnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateRealEstateAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private ConvertAnnouncementPriceAction $convertAnnouncementPriceAction,
        private RealEstateAnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, RealEstateAnnouncementRequestDto $dto): void
    {
        $realEstateAnnouncement = $this->repo->findById($id);
        $realEstateAnnouncement
            ->setPrice(($this->convertAnnouncementPriceAction)($dto->price, $dto->currency))
            ->setCurrency($dto->currency)
            ->setAdditionalFacility($dto->additionalFacility)
            ->setAddress($dto->address)
            ->setLocation($dto->location)
            ->setArea($dto->area)
            ->setBuildingMaterials($dto->buildingMaterials)
            ->setBuildingStyle($dto->buildingStyle)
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
            ->setLandArea($dto->landArea);

        if ($realEstateAnnouncement->getPrice()[$realEstateAnnouncement->getCurrency()] !== $dto->price[$realEstateAnnouncement->getCurrency()]) {
            $this->em->persist(AnnouncementHistory::createPriceHistory(
                $realEstateAnnouncement,
                $dto->price[$realEstateAnnouncement->getCurrency()],
                $realEstateAnnouncement->getPrice()[$realEstateAnnouncement->getCurrency()]
            ));
        }

        $this->em->flush();
    }
}
