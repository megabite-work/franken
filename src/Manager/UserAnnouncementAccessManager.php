<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\Response\ListResponse;
use App\Dto\UserAnnouncementAccess\UserAnnouncementAccessDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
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
                ->setAnnouncementId($announcementId);
            $this->em->persist($userAnnouncementAccess);
        }
    }

    public function createByDeviceToken(string $deviceToken, int $announcementId, string $type): void
    {
        $userAnnouncementAccess = $this->em
            ->getRepository(UserAnnouncementAccess::class)
            ->findOneBy(['deviceToken' => $deviceToken, 'type' => $type, 'announcementId' => $announcementId]);

        if ($userAnnouncementAccess === null) {
            $userAnnouncementAccess = (new UserAnnouncementAccess())
                ->setDeviceToken($deviceToken)
                ->setType($type)
                ->setAnnouncementId($announcementId);
            $this->em->persist($userAnnouncementAccess);
        }
    }

    public function hasUserAnnouncementAccess(RealEstateAnnouncement|UserCarAnnouncement $announcement, User $user): bool
    {
        if ($user->getId() === $announcement->getUser()->getId() || \in_array("ROLE_ADMIN", $user->getRoles(), true)) {
            return true;
        }

        return $this->em
            ->getRepository(UserAnnouncementAccess::class)
            ->hasUserAnnouncementAccess(
                user: $user,
                announcementId: $announcement->getId(),
                type: $announcement instanceof RealEstateAnnouncement
                    ? UserAnnouncementAccess::TYPE_REAL_ESTATE
                    : UserAnnouncementAccess::TYPE_USER_CAR,
            );
    }

    public function hasDeviceTokenAnnouncementAccess(RealEstateAnnouncement|UserCarAnnouncement $announcement, string $deviceToken): bool
    {
        return $this->em
            ->getRepository(UserAnnouncementAccess::class)
            ->hasDeviceTokenAnnouncementAccess(
                deviceToken: $deviceToken,
                announcementId: $announcement->getId(),
                type: $announcement instanceof RealEstateAnnouncement
                    ? UserAnnouncementAccess::TYPE_REAL_ESTATE
                    : UserAnnouncementAccess::TYPE_USER_CAR,
            );
    }

    public function list(int $id): ListResponse
    {
        $user = $this->em->getReference(User::class, $id);
        $realEstates = [];
        $userCars = [];
        $data = $this->em
            ->getRepository(UserAnnouncementAccess::class)
            ->findBy(['user' => $user]);

        foreach ($data as $access) {
            if ($access->getType() === UserAnnouncementAccess::TYPE_REAL_ESTATE) {
                $realEstates[] = $access->getAnnouncementId();
            } else {
                $userCars[] = $access->getAnnouncementId();
            }
        }

        $realEstateAnnouncements = $this->em->getRepository(RealEstateAnnouncement::class)->findAllIndexedById($realEstates);
        $userCarAnnouncements = $this->em->getRepository(UserCarAnnouncement::class)->findAllIndexedById($userCars);

        \array_walk_recursive($data, function (&$entity) use ($realEstateAnnouncements, $userCarAnnouncements) {
            $announcement = null;
            if ($entity->getType() === UserAnnouncementAccess::TYPE_REAL_ESTATE) {
                $announcement = $realEstateAnnouncements[$entity->getAnnouncementId()] ? RealEstateAnnouncementDto::fromEntity($realEstateAnnouncements[$entity->getAnnouncementId()]) : null;
            } else {
                $announcement = $userCarAnnouncements[$entity->getAnnouncementId()] ? UserCarAnnouncementDto::fromEntity($userCarAnnouncements[$entity->getAnnouncementId()]) : null;
            }

            $entity = UserAnnouncementAccessDto::fromEntity($entity, $announcement);
        });

        return new ListResponse($data);
    }
}
