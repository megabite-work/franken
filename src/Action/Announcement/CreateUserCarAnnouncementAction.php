<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Action\CurrencyRate\ConvertAnnouncementPriceAction;
use App\Action\File\AssignFileToTargetAction;
use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Announcement\UserCarAnnouncementRequestDto;
use App\Entity\Category;
use App\Entity\User;
use App\Entity\UserCar;
use App\Entity\UserCarAnnouncement;
use App\Enum\DealType;
use Doctrine\ORM\EntityManagerInterface;

final class CreateUserCarAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private ConvertAnnouncementPriceAction $convertAnnouncementPriceAction,
        private AssignFileToTargetAction $assignFileToTargetAction,
    ) {
    }

    public function __invoke(UserCarAnnouncementRequestDto $dto, User $user): AnnouncementDto
    {
        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $userCar = $this->em->getReference(UserCar::class, $dto->userCarId);
        /**
         * @var UserCarAnnouncement $announcement
         */
        $announcement = (new UserCarAnnouncement())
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
            ->setUserCar($userCar)
            ->setBodyType($dto->bodyType)
            ->setManufacturingYear($dto->manufacturingYear)
            ->setColor($dto->color)
            ->setState($dto->state)
            ->setDrivenKm($dto->drivenKm)
            ->setCategory($category)
            ->setDealType(DealType::from($dto->dealType))
            ->setUser($user)
            ->setSlug(DealType::from($dto->dealType), UserCarAnnouncement::SLUG_KEY);
        $this->em->persist($announcement);
        $this->em->flush();

        $files = array_merge($dto->images ?? [], $dto->videos ?? []);
        ($this->assignFileToTargetAction)($files, $announcement);

        return AnnouncementDto::forShowAction($announcement);
    }
}
