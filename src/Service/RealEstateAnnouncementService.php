<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementRequestDto;
use App\Dto\Response\ListResponse;
use App\Entity\Category;
use App\Entity\RealEstateAnnouncement;
use App\Entity\Service;
use App\Entity\User;
use App\Repository\RealEstateAnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class RealEstateAnnouncementService
{
    public function __construct(
        private EntityManagerInterface $em,
        private RealEstateAnnouncementRepository $realEstateAnnouncementRepository,
        private CurrencyRateService $currencyRateService
    ) {}

    public function create(RealEstateAnnouncementRequestDto $dto, User $user): void
    {
        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $service = $this->em->getReference(Service::class, $dto->serviceId);
        $realEstateAnnouncement = (new RealEstateAnnouncement())
            ->setPrice($this->currencyRateService->convertAnnouncementPrice($dto->price, $dto->currency))
            ->setCurrency($dto->currency)
            ->setAdditionalFacility($dto->additionalFacility)
            ->setAddress($dto->address)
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
            ->setStatus($dto->status)
            ->setFloorCount($dto->floorCount)
            ->setGateCount($dto->gateCount)
            ->setPlanningImage($dto->planningImage)
            ->setHomeDetails($dto->homeDetails)
            ->setHomePlan($dto->homePlan)
            ->setLandArea($dto->landArea)
            ->setCategory($category)
            ->setService($service)
            ->setUser($user)
            ->setSlug($this->generateSlug($service->getKey()));
        $this->em->persist($realEstateAnnouncement);
    }

    public function update(int $id, RealEstateAnnouncementRequestDto $dto): void
    {
        $realEstateAnnouncement = $this->realEstateAnnouncementRepository->findById($id);
        $realEstateAnnouncement
            ->setPrice($this->currencyRateService->convertAnnouncementPrice($dto->price, $dto->currency))
            ->setCurrency($dto->currency)
            ->setAdditionalFacility($dto->additionalFacility)
            ->setAddress($dto->address)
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
            ->setStatus($dto->status)
            ->setFloorCount($dto->floorCount)
            ->setGateCount($dto->gateCount)
            ->setPlanningImage($dto->planningImage)
            ->setHomeDetails($dto->homeDetails)
            ->setHomePlan($dto->homePlan)
            ->setViews($dto->views)
            ->setLandArea($dto->landArea);

        if ($dto->categoryId !== null && $dto->categoryId !== $realEstateAnnouncement->getCategory()->getId()) {
            $category = $this->em->getReference(Category::class, $dto->categoryId);
            $realEstateAnnouncement->setCategory($category);
        }
        if ($dto->serviceId !== null && $dto->serviceId !== $realEstateAnnouncement->getService()->getId()) {
            $service = $this->em->getReference(Service::class, $dto->serviceId);
            $realEstateAnnouncement->setService($service);
        }
    }

    public function delete(int $id): void
    {
        $realEstateAnnouncement = $this->realEstateAnnouncementRepository->find($id);
        $this->em->remove($realEstateAnnouncement);
    }

    public function list(RealEstateAnnouncementQueryDto $dto): ListResponse
    {
        $data = $this->realEstateAnnouncementRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $entity = RealEstateAnnouncementDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id): RealEstateAnnouncementDto
    {
        return RealEstateAnnouncementDto::fromEntityFull(
            $this->realEstateAnnouncementRepository->findById($id)
        );
    }

    private function generateSlug(string $key = 'I'): string
    {
        return 'M' . $key . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);
    }
}
