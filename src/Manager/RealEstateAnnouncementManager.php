<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementRequestDto;
use App\Dto\Response\ListResponse;
use App\Entity\Category;
use App\Entity\RealEstate;
use App\Entity\RealEstateAnnouncement;
use App\Entity\Service;
use App\Entity\User;
use App\Entity\UserAnnouncementAccess;
use App\Entity\UserDevice;
use App\Entity\UserTransaction;
use App\Exception\ErrorException;
use App\Manager\CurrencyRateManager;
use Doctrine\ORM\EntityManagerInterface;

final class RealEstateAnnouncementManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private CurrencyRateManager $currencyRateManager,
        private UserTariffManager $userTariffManager,
        private UserAnnouncementAccessManager $userAnnouncementAccessManager,
        private UserTransactionManager $userTransactionManager
    ) {}

    public function create(RealEstateAnnouncementRequestDto $dto, User $user): void
    {
        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $service = $this->em->getReference(Service::class, $dto->serviceId);
        $realEstate = $this->em->getReference(RealEstate::class, $dto->realEstateId);
        $realEstateAnnouncement = (new RealEstateAnnouncement())
            ->setPrice($this->currencyRateManager->convertAnnouncementPrice($dto->price, $dto->currency))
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
    }

    public function update(int $id, RealEstateAnnouncementRequestDto $dto): void
    {
        /** 
         * @var RealEstateAnnouncement $realEstateAnnouncement
         */
        $realEstateAnnouncement = $this->em->getRepository(RealEstateAnnouncement::class)->findById($id);
        $realEstateAnnouncement
            ->setPrice($this->currencyRateManager->convertAnnouncementPrice($dto->price, $dto->currency))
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
        $realEstateAnnouncement = $this->em->getRepository(RealEstateAnnouncement::class)->find($id);
        $this->em->remove($realEstateAnnouncement);
    }

    public function list(RealEstateAnnouncementQueryDto $dto): ListResponse
    {
        if ($dto->count) {
            $count = $this->em->getRepository(RealEstateAnnouncement::class)->countByFilter($dto);
            $data = compact('count');
            $pagination = null;
        } else {
            $paginator = $this->em->getRepository(RealEstateAnnouncement::class)->findAllByQuery($dto);
            $data = $paginator->getData();
            $pagination = $paginator->getPagination();

            \array_walk_recursive($data, function (&$entity) {
                $entity = RealEstateAnnouncementDto::fromEntity($entity);
            });
        }

        return new ListResponse($data, $pagination);
    }

    public function show(int $id, ?User $user = null, ?string $deviceToken = null): RealEstateAnnouncementDto
    {
        /**
         * @var RealEstateAnnouncement $realEstateAnnouncement
         */
        $realEstateAnnouncement = $this->em->getRepository(RealEstateAnnouncement::class)->findById($id);
        if ($user instanceof User) {
            $this->incrementView($realEstateAnnouncement, $user);
            $hasUserAnnouncementAccess = $this->userAnnouncementAccessManager
                ->hasUserAnnouncementAccess($realEstateAnnouncement, $user);
        } else if (!empty($deviceToken)) {
            $realEstateAnnouncement->setViews($realEstateAnnouncement->getViews() + 1);
            $hasUserAnnouncementAccess = $this->userAnnouncementAccessManager
                ->hasDeviceTokenAnnouncementAccess($realEstateAnnouncement, $deviceToken);
        }
        $this->em->flush();

        return RealEstateAnnouncementDto::fromEntityFull($realEstateAnnouncement, $hasUserAnnouncementAccess);
    }

    public function contact(int $id, User $user, ?bool $fromBalance = false): void
    {
        if (!empty($user->getBonus()) && !empty($user->getBonus()['view'])) {
            $limit = (int) $user->getBonus()['view'] - 1;
            $bonus = $limit > 0 ? ['view' => $limit] : ['view' => 0];
            $user->setBonus($bonus);
        } elseif ($fromBalance) {
            $service = $this->em
                ->getRepository(Service::class)
                ->findOneBy(['key' => RealEstateAnnouncement::VIEW_CONTACT_SERVICE_KEY]);

            if ($user->getBalance() < $service->getPrice()) {
                throw new ErrorException('Announcement', 'Not enough balance');
            }

            $user->setBalance($user->getBalance() - $service->getPrice());
            $this->userTransactionManager->createAndPersistForAnnouncement($user, $service->getPrice(), UserTransaction::FOR_REAL_ESTATE_ANNOUNCEMENT, $service->getId());
        } else {
            $this->userTariffManager->checkUserTariffUsedAndDecrement($user);
        }
        $this->userAnnouncementAccessManager->create($user, $id, UserAnnouncementAccess::TYPE_REAL_ESTATE);
    }

    public function contactByDeviceToken(int $id, string $deviceToken): void
    {
        $deviceTokenEntity = $this->em->getRepository(UserDevice::class)->findOneBy(['deviceToken' => $deviceToken]);
        if (!empty($deviceTokenEntity->getBonus()) && $deviceTokenEntity->getBonus() > 0) {
            $deviceTokenEntity->setBonus($deviceTokenEntity->getBonus() - 1);
            $this->userAnnouncementAccessManager->createByDeviceToken($deviceToken, $id, UserAnnouncementAccess::TYPE_REAL_ESTATE);
        } else {
            throw new ErrorException('Announcement', 'Not enough bonus');
        }
    }

    private function generateSlug(string $key = 'I'): string
    {
        return 'M' . $key . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);
    }

    private function incrementView(RealEstateAnnouncement $announcement, User $user): void
    {
        if ($user->getId() === $announcement->getUser()->getId() || \in_array("ROLE_ADMIN", $user->getRoles(), true)) {
            return;
        }

        $announcement->setViews($announcement->getViews() + 1);
    }
}
