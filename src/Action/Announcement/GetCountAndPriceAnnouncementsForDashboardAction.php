<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Entity\Announcement;
use App\Entity\AnnouncementHistory;
use App\Repository\AnnouncementRepository;

final class GetCountAndPriceAnnouncementsForDashboardAction
{
    public function __construct(
        private AnnouncementRepository $repo
    ) {}

    public function __invoke(): array
    {
        $count = $this->repo->totalCount();
        $activeCount = $this->repo->countByStatus(Announcement::STATUS_ACTIVE);
        $noActiveCount = $this->repo->countByStatus(Announcement::STATUS_NOT_ACTIVE);
        $deletedCount = $this->repo->countByStatus(Announcement::STATUS_DELETED);
        $moderationCount = $this->repo->countByStatus(Announcement::STATUS_SENT_TO_MODERATION);
        $price = $this->repo->totalPriceSumByType(AnnouncementHistory::TYPE_POST);
        $topPrice = $this->repo->totalPriceSumByType(AnnouncementHistory::TYPE_TOP);
        $topCount = $this->repo->topCount();

        return [
            'count' => $count,
            'activeCount' => $activeCount,
            'noActiveCount' => $noActiveCount,
            'deletedCount' => $deletedCount,
            'moderationCount' => $moderationCount,
            'price' => $price,
            'topPrice' => $topPrice,
            'topCount' => $topCount,
        ];
    }
}
