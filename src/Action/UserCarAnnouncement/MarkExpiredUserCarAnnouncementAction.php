<?php

declare(strict_types=1);

namespace App\Action\UserCarAnnouncement;

use App\Repository\UserCarAnnouncementRepository;

final class MarkExpiredUserCarAnnouncementAction
{
    public function __construct(
        private UserCarAnnouncementRepository $repo,
    ) {}


    public function __invoke()
    {
        $this->repo->markExpired();
    }
}
