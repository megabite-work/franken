<?php

declare(strict_types=1);

namespace App\Action\UserCarAnnouncement;

use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Entity\User;
use App\Entity\UserCarAnnouncement;
use App\Manager\UserAnnouncementAccessManager;
use App\Repository\UserCarAnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class GetUserCarAnnouncementByIdAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserAnnouncementAccessManager $userAnnouncementAccessManager,
        private UserCarAnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, ?User $user = null, ?string $deviceToken = null): UserCarAnnouncementDto
    {
        $userCarAnnouncement = $this->repo->findById($id);
        if ($user instanceof User) {
            $this->incrementView($userCarAnnouncement, $user);
            $hasUserAnnouncementAccess = $this->userAnnouncementAccessManager
                ->hasUserAnnouncementAccess($userCarAnnouncement, $user);
        } else if (!empty($deviceToken)) {
            $userCarAnnouncement->setViews($userCarAnnouncement->getViews() + 1);
            $hasUserAnnouncementAccess = $this->userAnnouncementAccessManager
                ->hasDeviceTokenAnnouncementAccess($userCarAnnouncement, $deviceToken);
        }
        $this->em->flush();

        return UserCarAnnouncementDto::fromEntityFull(
            $userCarAnnouncement,
            $hasUserAnnouncementAccess
        );
    }

    private function incrementView(UserCarAnnouncement $announcement, User $user): void
    {
        if (
            $user->getId() === $announcement->getUser()->getId() ||
            \in_array("ROLE_ADMIN", $user->getRoles(), true)
        ) {
            return;
        }

        $announcement->setViews($announcement->getViews() + 1);
    }
}
