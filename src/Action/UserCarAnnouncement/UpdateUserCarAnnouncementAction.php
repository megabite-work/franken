<?php

declare(strict_types=1);

namespace App\Action\UserCarAnnouncement;

use App\Action\CurrencyRate\ConvertAnnouncementPriceAction;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementRequestDto;
use App\Repository\UserCarAnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateUserCarAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserCarAnnouncementRepository $repo,
        private ConvertAnnouncementPriceAction $convertAnnouncementPriceAction
    ) {}

    public function __invoke(int $id, UserCarAnnouncementRequestDto $dto): void
    {
        $userCarAnnouncement = $this->repo->findById($id);
        $userCarAnnouncement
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
            ->setDrivenKm($dto->drivenKm);
        $this->em->flush();
    }
}
