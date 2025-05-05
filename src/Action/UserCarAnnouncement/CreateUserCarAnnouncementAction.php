<?php

declare(strict_types=1);

namespace App\Action\UserCarAnnouncement;

use App\Action\CurrencyRate\ConvertAnnouncementPriceAction;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementRequestDto;
use App\Entity\Category;
use App\Entity\Service;
use App\Entity\User;
use App\Entity\UserCar;
use App\Entity\UserCarAnnouncement;
use Doctrine\ORM\EntityManagerInterface;

final class CreateUserCarAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private ConvertAnnouncementPriceAction $convertAnnouncementPriceAction
    ) {}

    public function __invoke(UserCarAnnouncementRequestDto $dto, User $user): UserCarAnnouncementDto
    {
        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $service = $this->em->getReference(Service::class, $dto->serviceId);
        $userCar = $this->em->getReference(UserCar::class, $dto->userCarId);
        $userCarAnnouncement = (new UserCarAnnouncement())
        ->setPrice(($this->convertAnnouncementPriceAction)($dto->price, $dto->currency))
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

        return UserCarAnnouncementDto::fromEntity($userCarAnnouncement);
    }

    private function generateSlug(string $key = 'I'): string
    {
        return 'A' . $key . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);
    }
}
