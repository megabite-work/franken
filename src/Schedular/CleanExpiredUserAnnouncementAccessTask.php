<?php

declare(strict_types=1);

namespace App\Schedular;

use App\Manager\UserAnnouncementAccessManager;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCronTask(expression: '2 1 * * *', timezone: 'Asia/Tashkent')]
final class CleanExpiredUserAnnouncementAccessTask
{
    public function __construct(
        private UserAnnouncementAccessManager $userAnnouncementAccessManager
    ) {}

    public function __invoke()
    {
        $this->userAnnouncementAccessManager->cleanExpiredUserAnnouncementAccess();
    }
}
