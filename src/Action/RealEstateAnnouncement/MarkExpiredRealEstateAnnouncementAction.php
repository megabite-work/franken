<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Repository\RealEstateAnnouncementRepository;

final class MarkExpiredRealEstateAnnouncementAction
{
    public function __construct(
        private RealEstateAnnouncementRepository $repo,
    ) {}


    public function __invoke()
    {
        $this->repo->markExpired();
    }
}
