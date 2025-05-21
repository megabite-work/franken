<?php

declare(strict_types=1);

namespace App\Action\UserCarAnnouncement;

use App\Action\UserAnnouncementAccess\CheckUserHasUserAnnouncementAccessAction;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Entity\User;
use App\Entity\UserCarAnnouncement;
use App\Entity\UserFavorite;
use App\Repository\UserCarAnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class GetUserCarAnnouncementByIdAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private CheckUserHasUserAnnouncementAccessAction $checkUserHasUserAnnouncementAccessAction,
        private UserCarAnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, ?User $user = null, ?string $deviceToken = null): UserCarAnnouncementDto
    {
        $userCarAnnouncement = $this->repo->findById($id);
        $hasUserAnnouncementAccess = false;
        if ($user instanceof User) {
            $isFavorite = $this->em
                ->getRepository(UserFavorite::class)
                ->findOneBy(['user' => $user, 'announcementId' => $id, 'type' => UserFavorite::TYPE_USER_CAR]) ? true : false;
            $userCarAnnouncement->setIsFavorite($isFavorite);
            $this->incrementView($userCarAnnouncement, $user);
            $hasUserAnnouncementAccess = ($this->checkUserHasUserAnnouncementAccessAction)($userCarAnnouncement, $user);
        } else if (!empty($deviceToken)) {
            $userCarAnnouncement->setViews($userCarAnnouncement->getViews() + 1);
            $hasUserAnnouncementAccess = ($this->checkUserHasUserAnnouncementAccessAction)($userCarAnnouncement, $deviceToken);
        }
        $userCarAnnouncement->setHasUserAnnouncementAccess($hasUserAnnouncementAccess);
        $this->em->flush();

        return UserCarAnnouncementDto::fromEntityFull(
            $userCarAnnouncement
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
