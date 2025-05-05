<?php

declare(strict_types=1);

namespace App\Action\UserAnnouncementAccess;

use App\Entity\User;
use App\Entity\UserAnnouncementAccess;
use App\Repository\UserAnnouncementAccessRepository;
use Doctrine\ORM\EntityManagerInterface;

final class CreateUserAnnouncementAccessAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserAnnouncementAccessRepository $repo,
    ) {}

    public function __invoke(User|string $source, int $announcementId, string $type)
    {
        if ($source instanceof User) {
            $this->create($source, $announcementId, $type);
        } else {
            $this->createByDeviceToken($source, $announcementId, $type);
        }
    }

    private function create(User $user, int $announcementId, string $type): void
    {
        $userAnnouncementAccess = $this->repo
            ->findOneBy(['user' => $user, 'type' => $type, 'announcementId' => $announcementId]);

        if ($userAnnouncementAccess === null) {
            $userAnnouncementAccess = (new UserAnnouncementAccess())
                ->setUser($user)
                ->setType($type)
                ->setAnnouncementId($announcementId);
            $this->em->persist($userAnnouncementAccess);
        }
    }

    private function createByDeviceToken(string $deviceToken, int $announcementId, string $type): void
    {
        $userAnnouncementAccess = $this->repo
            ->findOneBy(['deviceToken' => $deviceToken, 'type' => $type, 'announcementId' => $announcementId]);

        if ($userAnnouncementAccess === null) {
            $userAnnouncementAccess = (new UserAnnouncementAccess())
                ->setDeviceToken($deviceToken)
                ->setType($type)
                ->setAnnouncementId($announcementId);
            $this->em->persist($userAnnouncementAccess);
        }
    }
}
