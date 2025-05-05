<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Action\CurrencyRate\ConvertAnnouncementPriceAction;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementRequestDto;
use App\Entity\Category;
use App\Entity\RealEstate;
use App\Entity\RealEstateAnnouncement;
use App\Entity\Service;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

final class CreateRealEstateAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private ConvertAnnouncementPriceAction $convertAnnouncementPriceAction
    ) {}

    public function __invoke(RealEstateAnnouncementRequestDto $dto, User $user): RealEstateAnnouncementDto
    {
        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $service = $this->em->getReference(Service::class, $dto->serviceId);
        $realEstate = $this->em->getReference(RealEstate::class, $dto->realEstateId);
        $realEstateAnnouncement = (new RealEstateAnnouncement())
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
            ->setLandArea($dto->landArea)
            ->setCategory($category)
            ->setService($service)
            ->setUser($user)
            ->setRealEstate($realEstate)
            ->setSlug($this->generateSlug($service->getKey()));
        $this->em->persist($realEstateAnnouncement);
        $this->em->flush();

        return RealEstateAnnouncementDto::fromEntity($realEstateAnnouncement);
    }

    private function generateSlug(string $key = 'I'): string
    {
        return 'M' . $key . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);
    }
}
