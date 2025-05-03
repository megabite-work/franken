<?php

declare(strict_types=1);

namespace App\Schedular;

use App\Manager\RealEstateAnnouncementManager;
use App\Manager\UserCarAnnouncementManager;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCronTask(expression: '8 1 * * *', timezone: 'Asia/Tashkent')]
final class MarkExpiredAnnouncementTask
{
    public function __construct(
        private RealEstateAnnouncementManager $realEstateAnnouncementManager,
        private UserCarAnnouncementManager $userCarAnnouncementManager
    ) {}

    public function __invoke()
    {
        $this->realEstateAnnouncementManager->markExpired();
        $this->userCarAnnouncementManager->markExpired();
    }
}
