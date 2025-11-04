<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Action\CurrencyRate\ConvertAnnouncementPriceAction;
use App\Action\File\AssignFileToTargetAction;
use App\Dto\Announcement\RealEstateAnnouncementRequestDto;
use App\Entity\AnnouncementHistory;
use App\Entity\RealEstateAnnouncement;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateRealEstateAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $repo,
        private ConvertAnnouncementPriceAction $convertAnnouncementPriceAction,
        private AssignFileToTargetAction $assignFileToTargetAction,
    ) {
    }

    public function __invoke(int $id, RealEstateAnnouncementRequestDto $dto): void
    {
        /**
         * @var RealEstateAnnouncement $announcement
         */
        $announcement = $this->repo->findById($id);
        $announcement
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
            ->setLocationDetails($dto->locationDetails)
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

        if ($announcement->getPrice()[$announcement->getCurrency()] !== $dto->price[$announcement->getCurrency()]) {
            $this->em->persist(AnnouncementHistory::createPriceHistory(
                $announcement,
                $dto->price[$announcement->getCurrency()],
                $announcement->getPrice()[$announcement->getCurrency()]
            ));
        }

        $files = array_merge($dto->images ?? [], $dto->videos ?? []);
        ($this->assignFileToTargetAction)($files, $announcement);
    }
}
