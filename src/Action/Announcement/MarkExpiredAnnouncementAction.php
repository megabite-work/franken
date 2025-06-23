<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Repository\AnnouncementRepository;

final class MarkExpiredAnnouncementAction
{
    public function __construct(
        private AnnouncementRepository $repo,
    ) {
    }

    public function __invoke()
    {
        $this->repo->markExpired();
    }
}
