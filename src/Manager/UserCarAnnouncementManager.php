<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Response\ListResponse;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementRequestDto;
use App\Entity\Category;
use App\Entity\Service;
use App\Entity\User;
use App\Entity\UserAnnouncementAccess;
use App\Entity\UserCar;
use App\Entity\UserCarAnnouncement;
use App\Entity\UserDevice;
use App\Entity\UserTransaction;
use App\Exception\ErrorException;
use App\Manager\CurrencyRateManager;
use App\Manager\UserAnnouncementAccessManager;
use App\Manager\UserTariffManager;
use App\Manager\UserTransactionManager;
use Doctrine\ORM\EntityManagerInterface;

final class UserCarAnnouncementManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private CurrencyRateManager $currencyRateManager,
        private UserAnnouncementAccessManager $userAnnouncementAccessManager,
        private UserTariffManager $userTariffManager,
        private UserTransactionManager $userTransactionManager
    ) {}

    public function create(UserCarAnnouncementRequestDto $dto, User $user): void
    {
        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $service = $this->em->getReference(Service::class, $dto->serviceId);
        $userCar = $this->em->getReference(UserCar::class, $dto->userCarId);
        $userCarAnnouncement = (new UserCarAnnouncement())
            ->setPrice($this->currencyRateManager->convertAnnouncementPrice($dto->price, $dto->currency))
            ->setCurrency($dto->currency)
            ->setAddress($dto->address)
            ->setLocation($dto->location)
            ->setDetails($dto->details)
            ->setPriceOptions($dto->priceOptions)
            ->setVideos($dto->videos)
            ->setImages($dto->images)
            ->setFuelType($dto->fuelType)
            ->setEngineSize($dto->engineSize)
            ->setEngineType($dto->engineType)
            ->setTransmission($dto->transmission)
            ->setBodyType($dto->bodyType)
            ->setManufacturingYear($dto->manufacturingYear)
            ->setColor($dto->color)
            ->setState($dto->state)
            ->setDrivenKm($dto->drivenKm)
            ->setCategory($category)
            ->setService($service)
            ->setUser($user)
            ->setUserCar($userCar)
            ->setSlug($this->generateSlug($service->getKey()));
        $this->em->persist($userCarAnnouncement);
    }

    public function update(int $id, UserCarAnnouncementRequestDto $dto): void
    {
        /**
         * @var UserCarAnnouncement $userCarAnnouncement
         */
        $userCarAnnouncement = $this->em->getRepository(UserCarAnnouncement::class)->findById($id);
        $userCarAnnouncement
            ->setPrice($this->currencyRateManager->convertAnnouncementPrice($dto->price, $dto->currency))
            ->setCurrency($dto->currency)
            ->setAddress($dto->address)
            ->setLocation($dto->location)
            ->setDetails($dto->details)
            ->setPriceOptions($dto->priceOptions)
            ->setVideos($dto->videos)
            ->setImages($dto->images)
            ->setFuelType($dto->fuelType)
            ->setEngineSize($dto->engineSize)
            ->setEngineType($dto->engineType)
            ->setTransmission($dto->transmission)
            ->setBodyType($dto->bodyType)
            ->setManufacturingYear($dto->manufacturingYear)
            ->setColor($dto->color)
            ->setState($dto->state)
            ->setDrivenKm($dto->drivenKm);

        if ($dto->categoryId !== null && $dto->categoryId !== $userCarAnnouncement->getCategory()->getId()) {
            $category = $this->em->getReference(Category::class, $dto->categoryId);
            $userCarAnnouncement->setCategory($category);
        }
        if ($dto->serviceId !== null && $dto->serviceId !== $userCarAnnouncement->getService()->getId()) {
            $service = $this->em->getReference(Service::class, $dto->serviceId);
            $userCarAnnouncement->setService($service);
        }
    }

    public function delete(int $id): void
    {
        $userCarAnnouncement = $this->em->getRepository(UserCarAnnouncement::class)->find($id);
        $this->em->remove($userCarAnnouncement);
    }

    public function list(UserCarAnnouncementQueryDto $dto): ListResponse
    {
        if ($dto->count) {
            $count = $this->em->getRepository(UserCarAnnouncement::class)->countByFilter($dto);
            $data = compact('count');
            $pagination = null;
        } else {
            $paginator = $this->em->getRepository(UserCarAnnouncement::class)->findAllByQuery($dto);
            $data = $paginator->getData();
            $pagination = $paginator->getPagination();

            \array_walk_recursive($data, function (&$entity) use ($dto) {
                $entity = UserCarAnnouncementDto::fromEntity($entity);
            });
        }

        return new ListResponse($data, $pagination);
    }

    public function show(int $id, ?User $user = null, ?string $deviceToken = null): UserCarAnnouncementDto
    {
        /**
         * @var UserCarAnnouncement $userCarAnnouncement
         */
        $userCarAnnouncement = $this->em->getRepository(UserCarAnnouncement::class)->findById($id);
        if ($user instanceof User) {
            $this->incrementView($userCarAnnouncement, $user);
            $hasUserAnnouncementAccess = $this->userAnnouncementAccessManager
                ->hasUserAnnouncementAccess($userCarAnnouncement, $user);
        } else if (!empty($deviceToken)) {
            $userCarAnnouncement->setViews($userCarAnnouncement->getViews() + 1);
            $hasUserAnnouncementAccess = $this->userAnnouncementAccessManager
                ->hasDeviceTokenAnnouncementAccess($userCarAnnouncement, $deviceToken);
        }
        $this->em->flush();

        return UserCarAnnouncementDto::fromEntityFull($userCarAnnouncement, $hasUserAnnouncementAccess);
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
                ->findOneBy(['key' => UserCarAnnouncement::VIEW_CONTACT_SERVICE_KEY]);

            if ($user->getBalance() < $service->getPrice()) {
                throw new ErrorException('Announcement', 'Not enough balance');
            }

            $user->setBalance($user->getBalance() - $service->getPrice());
            $this->userTransactionManager->createAndPersistForAnnouncement($user, $service->getPrice(), UserTransaction::FOR_USER_CAR_ANNOUNCEMENT, $service->getId());
        } else {
            $this->userTariffManager->checkUserTariffUsedAndDecrement($user);
        }
        $this->userAnnouncementAccessManager->create($user, $id, UserAnnouncementAccess::TYPE_USER_CAR);
    }

    public function contactByDeviceToken(int $id, string $deviceToken): void
    {
        $deviceTokenEntity = $this->em->getRepository(UserDevice::class)->findOneBy(['deviceToken' => $deviceToken]);
        if (!empty($deviceTokenEntity->getBonus()) && $deviceTokenEntity->getBonus() > 0) {
            $deviceTokenEntity->setBonus($deviceTokenEntity->getBonus() - 1);
            $this->userAnnouncementAccessManager->createByDeviceToken($deviceToken, $id, UserAnnouncementAccess::TYPE_USER_CAR);
        } else {
            throw new ErrorException('Announcement', 'Not enough bonus');
        }
    }

    private function incrementView(UserCarAnnouncement $announcement, User $user): void
    {
        if ($user->getId() === $announcement->getUser()->getId() || \in_array("ROLE_ADMIN", $user->getRoles(), true)) {
            return;
        }

        $announcement->setViews($announcement->getViews() + 1);
    }

    private function generateSlug(string $key = 'I'): string
    {
        return 'A' . $key . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);
    }
}
