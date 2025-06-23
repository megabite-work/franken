<?php

declare(strict_types=1);

namespace App\Schedular;

use App\Action\Announcement\MarkExpiredAnnouncementAction;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCronTask(expression: '8 1 * * *', timezone: 'Asia/Tashkent')]
final class MarkExpiredAnnouncementTask
{
    public function __construct(
        private MarkExpiredAnnouncementAction $markExpiredAnnouncementAction,
    ) {
    }

    public function __invoke()
    {
        ($this->markExpiredAnnouncementAction)();
    }
}
