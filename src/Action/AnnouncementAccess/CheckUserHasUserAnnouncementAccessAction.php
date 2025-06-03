<?php

declare(strict_types=1);

namespace App\Action\AnnouncementAccess;

use App\Entity\Announcement;
use App\Entity\User;
use App\Repository\AnnouncementAccessRepository;

final class CheckUserHasUserAnnouncementAccessAction
{
    public function __construct(
        private AnnouncementAccessRepository $repo,
    ) {}

    public function __invoke(Announcement $announcement, User|string $user): bool
    {
        return $this->repo->hasAnnouncementAccess($announcement, $user);
    }
}
