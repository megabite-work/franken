<?php

declare(strict_types=1);

namespace App\Manager;

use App\Entity\RealEstateAnnouncement;
use App\Entity\User;
use App\Entity\UserAnnouncementAccess;
use App\Entity\UserCarAnnouncement;
use Doctrine\ORM\EntityManagerInterface;

final class UserAnnouncementAccessManager
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function create(User $user, int $announcementId, string $type): void
    {
        $userAnnouncementAccess = $this->em
            ->getRepository(UserAnnouncementAccess::class)
            ->findOneBy(['user' => $user, 'type' => $type, 'announcementId' => $announcementId]);

        if ($userAnnouncementAccess === null) {
            $userAnnouncementAccess = (new UserAnnouncementAccess())
                ->setUser($user)
                ->setType($type)
                ->setAnnouncementId($announcementId)
                ->setExpiresAt(new \DateTimeImmutable("+15 days"));
            $this->em->persist($userAnnouncementAccess);
        }
    }

    public function cleanExpiredUserAnnouncementAccess()
    {
        $this->em
            ->getRepository(UserAnnouncementAccess::class)
            ->cleanExpiredAccesses();
    }

    public function hasUserAnnouncementAccess(RealEstateAnnouncement|UserCarAnnouncement $announcement, User $user): bool
    {
        if ($user->getId() === $announcement->getUser()->getId() || \in_array("ROLE_ADMIN", $user->getRoles(), true)) {
            return true;
        }

        return $this->em->getRepository(UserAnnouncementAccess::class)->hasUserAnnouncementAccess(
            user: $user,
            announcementId: $announcement->getId(),
            type: $announcement instanceof RealEstateAnnouncement ? UserAnnouncementAccess::TYPE_REAL_ESTATE : UserAnnouncementAccess::TYPE_USER_CAR,
        );
    }
}
