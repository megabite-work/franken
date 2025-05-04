<?php

declare(strict_types=1);

namespace App\Schedular;

use App\Action\RealEstateAnnouncement\MarkExpiredRealEstateAnnouncementAction;
use App\Manager\UserCarAnnouncementManager;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCronTask(expression: '8 1 * * *', timezone: 'Asia/Tashkent')]
final class MarkExpiredAnnouncementTask
{
    public function __construct(
        private MarkExpiredRealEstateAnnouncementAction $markExpiredRealEstateAnnouncementAction,
        private UserCarAnnouncementManager $userCarAnnouncementManager
    ) {}

    public function __invoke()
    {
        ($this->markExpiredRealEstateAnnouncementAction)();
        $this->userCarAnnouncementManager->markExpired();
    }
}
