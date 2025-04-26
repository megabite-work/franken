<?php

namespace App\Repository;

use App\Entity\User;
use App\Entity\UserAnnouncementAccess;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserAnnouncementAccess>
 */
class UserAnnouncementAccessRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserAnnouncementAccess::class);
    }

    public function hasUserAnnouncementAccess(User $user, int $announcementId, string $type): bool
    {
        return (bool) $this->createQueryBuilder('a')
            ->select('1')
            ->where('a.user = :user')
            ->andWhere('a.announcementId = :announcementId')
            ->andWhere('a.type = :type')
            ->setParameter('user', $user)
            ->setParameter('announcementId', $announcementId)
            ->setParameter('type', $type)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function hasDeviceTokenAnnouncementAccess(string $deviceToken, int $announcementId, string $type): bool
    {
        return (bool) $this->createQueryBuilder('a')
            ->select('1')
            ->where('a.deviceToken = :deviceToken')
            ->andWhere('a.announcementId = :announcementId')
            ->andWhere('a.type = :type')
            ->setParameter('deviceToken', $deviceToken)
            ->setParameter('announcementId', $announcementId)
            ->setParameter('type', $type)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
