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
use App\Entity\UserCar;
use App\Entity\UserCarAnnouncement;
use App\Manager\CurrencyRateManager;
use Doctrine\ORM\EntityManagerInterface;

final class UserCarAnnouncementManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private CurrencyRateManager $currencyRateManager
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
            ->setStatus($dto->status)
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
            ->setStatus($dto->status)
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
        $paginator = $this->em->getRepository(UserCarAnnouncement::class)->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $entity = UserCarAnnouncementDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }

    public function show(int $id): UserCarAnnouncementDto
    {
        return UserCarAnnouncementDto::fromEntityFull(
            $this->em->getRepository(UserCarAnnouncement::class)->findById($id)
        );
    }

    private function generateSlug(string $key = 'I'): string
    {
        return 'A' . $key . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);
    }
}
