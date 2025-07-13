<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\AnnouncementQueryDto;
use App\Repository\AnnouncementRepository;

final class GetSimilarAnnouncementAction
{
    public function __construct(
        private AnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id): AnnouncementQueryDto
    {
        $announcement = $this->repo->findByIdForSimilar($id);

        return new AnnouncementQueryDto(
            type: $announcement->getType()->value,
            categoryIds: [$announcement->getCategory()->getId()],
            dealType: $announcement->getDealType()->value,
            status: $announcement->getStatus(),
            regions: [$announcement->getRegion()],
            districts: [$announcement->getDistrict()],
            currency: $announcement->getCurrency(),
            priceFrom: $announcement->getPrice()[$announcement->getCurrency()] * 0.9,
            priceTo: $announcement->getPrice()[$announcement->getCurrency()] * 1.1,
            priceOptions: $announcement->getPriceOptions(),
            buildingMaterials: $announcement->getBuildingMaterials(),
            infrastructures: $announcement->getInfrastructures(),
            homeDetails: $announcement->getHomeDetails(),
            excludeIds: [$id],
        );
    }
}
