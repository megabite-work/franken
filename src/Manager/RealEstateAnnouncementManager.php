<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementRequestDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementUpdateStatusDto;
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
        private UserTransactionManager $userTransactionManager,
        private UserServiceManager $userServiceManager
    ) {}

    public function create(RealEstateAnnouncementRequestDto $dto, User $user): RealEstateAnnouncementDto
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

        return RealEstateAnnouncementDto::fromEntity($realEstateAnnouncement);
    }

    public function updateStatus(int $id, RealEstateAnnouncementUpdateStatusDto $dto, ?User $operator = null): void
    {
        /** 
         * @var RealEstateAnnouncement $realEstateAnnouncement
         */
        $realEstateAnnouncement = $this->em->getRepository(RealEstateAnnouncement::class)->findById($id);
        $user = $realEstateAnnouncement->getUser();
        $service = $realEstateAnnouncement->getService();

        if ($dto->status === RealEstateAnnouncement::STATUS_SENT_TO_MODERATION && $realEstateAnnouncement->getStatus() === RealEstateAnnouncement::STATUS_EXPIRED) {
            $realEstateAnnouncement->setSendModerationAt(new \DateTimeImmutable())->setIsReposition(true);
        } elseif (
            $dto->status === RealEstateAnnouncement::STATUS_SENT_TO_MODERATION &&
            \in_array($realEstateAnnouncement->getStatus(), [RealEstateAnnouncement::STATUS_CREATED, RealEstateAnnouncement::STATUS_REJECTED], true)
        ) {
            if (!empty($user->getBonus()) && !empty($user->getBonus()['announcement'])) {
                $bonus = $user->getBonus();
                $limit = (int) $bonus['announcement'] - 1;
                $bonus['announcement'] = $limit > 0 ? $limit : 0;
                $user->setBonus($bonus);
            } else {
                if ($user->getBalance() < $service->getPrice()) {
                    throw new ErrorException('Announcement', 'Not enough balance');
                }

                $user->setBalance($user->getBalance() - $service->getPrice());
                $this->userTransactionManager->createAndPersist(
                    $user,
                    UserTransaction::RESERVED,
                    $service->getPrice(),
                    UserTransaction::FOR_REAL_ESTATE_ANNOUNCEMENT,
                    $realEstateAnnouncement->getId(),
                );
                $realEstateAnnouncement->setPayedAt(new \DateTimeImmutable());
            }
            $realEstateAnnouncement->setSendModerationAt(new \DateTimeImmutable())->setPayedAt(new \DateTimeImmutable());
        } elseif ($dto->status === RealEstateAnnouncement::STATUS_CREATED && $realEstateAnnouncement->getStatus() === RealEstateAnnouncement::STATUS_SENT_TO_MODERATION) {
            $usertransaction = $this->em
                ->getRepository(UserTransaction::class)
                ->findOneBy([
                    'type' => UserTransaction::RESERVED,
                    'source' => $realEstateAnnouncement->getId(),
                    'user' => $user,
                    'why' => UserTransaction::FOR_REAL_ESTATE_ANNOUNCEMENT,
                ]);
            $realEstateAnnouncement->setSendModerationAt(null)->setPayedAt(null);
            $usertransaction->setStatus(UserTransaction::STATUS_CENCELLED);
            $user->setBalance($user->getBalance() + $usertransaction->getAmount());
        } elseif ($dto->status === RealEstateAnnouncement::STATUS_NOT_ACTIVE && $realEstateAnnouncement->getStatus() === RealEstateAnnouncement::STATUS_ACTIVE) {
            $realEstateAnnouncement->setStoppedAt(new \DateTimeImmutable());
        } elseif ($dto->status === RealEstateAnnouncement::STATUS_DELETED) {
            $realEstateAnnouncement->setDeletedAt(new \DateTime());
        } elseif ($dto->status === RealEstateAnnouncement::STATUS_ACTIVE && $realEstateAnnouncement->getStatus() === RealEstateAnnouncement::STATUS_NOT_ACTIVE) {
            $realEstateAnnouncement->setStoppedAt(null);
        } elseif ($operator) {
            $usertransaction = $this->em
                ->getRepository(UserTransaction::class)
                ->findOneBy([
                    'type' => UserTransaction::RESERVED,
                    'source' => $realEstateAnnouncement->getId(),
                    'user' => $user,
                    'why' => UserTransaction::FOR_REAL_ESTATE_ANNOUNCEMENT,
                ]);
            $realEstateAnnouncement->setMessage($dto->message)->setOperator($user);

            if ($dto->status === RealEstateAnnouncement::STATUS_ACCEPTED && $realEstateAnnouncement->getStatus() === RealEstateAnnouncement::STATUS_SENT_TO_MODERATION) {
                $realEstateAnnouncement->setAcceptedAt(new \DateTimeImmutable());
                if ($realEstateAnnouncement->getPayedAt()) {
                    $usertransaction->setStatus(UserTransaction::STATUS_SUCCESS)->setType(UserTransaction::OUTPUT);
                    $this->userServiceManager->createAndPersist($user, $service);
                } 
            } elseif ($dto->status === RealEstateAnnouncement::STATUS_REJECTED && $realEstateAnnouncement->getStatus() === RealEstateAnnouncement::STATUS_SENT_TO_MODERATION) {
                if ($realEstateAnnouncement->getPayedAt()) {
                    $usertransaction->setStatus(UserTransaction::STATUS_CENCELLED)->setType(UserTransaction::RESERVED);
                    $user->setBalance($user->getBalance() + $usertransaction->getAmount());
                } elseif (!empty($user->getBonus()) && isset($user->getBonus()['announcement'])) {
                    $bonus = $user->getBonus();
                    $bonus['announcement'] += 1;
                    $user->setBonus($bonus);
                }
            }
        }

        $realEstateAnnouncement->setStatus($dto->status);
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
            $bonus = $user->getBonus();
            $limit = (int) $bonus['view'] - 1;
            $bonus['view'] = $limit > 0 ? $limit : 0;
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
            $this->userServiceManager->createAndPersist($user, $service);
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

    public function markExpired()
    {
        $this->em->getRepository(RealEstateAnnouncement::class)->markExpired();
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
