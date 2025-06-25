<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Action\CurrencyRate\ConvertAnnouncementPriceAction;
use App\Action\File\AssignFileToTargetAction;
use App\Dto\Announcement\UserCarAnnouncementRequestDto;
use App\Entity\AnnouncementHistory;
use App\Entity\UserCarAnnouncement;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateUserCarAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $repo,
        private ConvertAnnouncementPriceAction $convertAnnouncementPriceAction,
        private AssignFileToTargetAction $assignFileToTargetAction,
    ) {
    }

    public function __invoke(int $id, UserCarAnnouncementRequestDto $dto): void
    {
        /**
         * @var UserCarAnnouncement $announcement
         */
        $announcement = $this->repo->findById($id);
        $announcement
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
