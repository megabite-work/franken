<?php

declare(strict_types=1);

namespace App\Action\UserAnnouncementAccess;

use App\Entity\RealEstateAnnouncement;
use App\Entity\User;
use App\Entity\UserAnnouncementAccess;
use App\Entity\UserCarAnnouncement;
use App\Repository\UserAnnouncementAccessRepository;

final class CheckUserHasUserAnnouncementAccessAction
{
    public function __construct(
        private UserAnnouncementAccessRepository $repo,
    ) {}

    public function __invoke(RealEstateAnnouncement|UserCarAnnouncement $announcement, User|string $source): bool
    {
        if ($source instanceof User) {
            return $this->hasUserAnnouncementAccess($announcement, $source);
        }
        
        return $this->hasDeviceTokenAnnouncementAccess($announcement, $source);
    }

    private function hasUserAnnouncementAccess(RealEstateAnnouncement|UserCarAnnouncement $announcement, User $user): bool
    {
        if ($user->getId() === $announcement->getUser()->getId() || \in_array("ROLE_ADMIN", $user->getRoles(), true)) {
            return true;
        }

        return $this->repo
            ->hasUserAnnouncementAccess(
                user: $user,
                announcementId: $announcement->getId(),
                type: $announcement instanceof RealEstateAnnouncement
                    ? UserAnnouncementAccess::TYPE_REAL_ESTATE
                    : UserAnnouncementAccess::TYPE_USER_CAR,
            );
    }

    private function hasDeviceTokenAnnouncementAccess(RealEstateAnnouncement|UserCarAnnouncement $announcement, string $deviceToken): bool
    {
        return $this->repo
            ->hasDeviceTokenAnnouncementAccess(
                deviceToken: $deviceToken,
                announcementId: $announcement->getId(),
                type: $announcement instanceof RealEstateAnnouncement
                    ? UserAnnouncementAccess::TYPE_REAL_ESTATE
                    : UserAnnouncementAccess::TYPE_USER_CAR,
            );
    }
}
