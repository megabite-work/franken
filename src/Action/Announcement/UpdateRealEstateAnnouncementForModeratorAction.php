<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\UpdateRealEstateAnnouncementForModeratorDto;
use App\Entity\RealEstateAnnouncement;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateRealEstateAnnouncementForModeratorAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, UpdateRealEstateAnnouncementForModeratorDto $dto): void
    {
        /** @var RealEstateAnnouncement $announcement */
        $announcement = $this->repo->findById($id);
        $announcement
            ->setBuildingMaterials($dto->buildingMaterials ?? $announcement->getBuildingMaterials())
            ->setDetails($dto->details ?? $announcement->getDetails())
            ->setPriceOptions($dto->priceOptions ?? $announcement->getPriceOptions())
            ->setVideos($dto->videos ?? $announcement->getVideos())
            ->setImages($dto->images ?? $announcement->getImages());

        $this->em->flush();
    }
}
