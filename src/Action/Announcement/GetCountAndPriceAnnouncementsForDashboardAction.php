<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\AnnouncementQueryDto;
use App\Entity\Announcement;
use App\Entity\AnnouncementHistory;
use App\Repository\AnnouncementRepository;

final class GetCountAndPriceAnnouncementsForDashboardAction
{
    public function __construct(
        private AnnouncementRepository $repo
    ) {}

    public function __invoke(AnnouncementQueryDto $dto): array
    {
        $count = $this->repo->totalCount($dto);
        $activeCount = $this->repo->countByStatus(Announcement::STATUS_ACTIVE, $dto);
        $noActiveCount = $this->repo->countByStatus(Announcement::STATUS_NOT_ACTIVE, $dto);
        $deletedCount = $this->repo->countByStatus(Announcement::STATUS_DELETED, $dto);
        $moderationCount = $this->repo->countByStatus(Announcement::STATUS_SENT_TO_MODERATION, $dto);
        $price = $this->repo->totalPriceSumByType(AnnouncementHistory::TYPE_POST, $dto);
        $topPrice = $this->repo->totalPriceSumByType(AnnouncementHistory::TYPE_TOP, $dto);
        $topCount = $this->repo->topCount($dto);

        return [
            'count' => $count ?? 0,
            'activeCount' => $activeCount ?? 0,
            'noActiveCount' => $noActiveCount ?? 0,
            'deletedCount' => $deletedCount ?? 0,
            'moderationCount' => $moderationCount ?? 0,
            'price' => $price ?? 0,
            'topPrice' => $topPrice ?? 0,
            'topCount' => $topCount ?? 0,
        ];
    }
}
