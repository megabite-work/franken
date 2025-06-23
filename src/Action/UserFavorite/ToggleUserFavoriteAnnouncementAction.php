<?php

declare(strict_types=1);

namespace App\Action\UserFavorite;

use App\Entity\Announcement;
use App\Entity\User;
use App\Entity\UserFavorite;
use Doctrine\ORM\EntityManagerInterface;

final class ToggleUserFavoriteAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $announcementId, User $user): void
    {
        $announcement = $this->em->getReference(Announcement::class, $announcementId);
        $userFavorite = (new UserFavorite())
            ->setAnnouncement($announcement)
            ->setUser($user);
        $this->em->persist($userFavorite);
        $this->em->flush();
    }
}
