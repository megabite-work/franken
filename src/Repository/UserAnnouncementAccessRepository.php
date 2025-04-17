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

    public function cleanExpiredAccesses(): void
    {
        $this->getEntityManager()->createQueryBuilder()
            ->delete('App\Entity\UserAnnouncementAccess', 'a')
            ->where('a.expiresAt < :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->getQuery()
            ->execute();
    }

    public function hasUserAnnouncementAccess(User $user, int $announcementId, string $type): bool
    {
        return (bool) $this->createQueryBuilder('a')
            ->select('1')
            ->where('a.user = :user')
            ->andWhere('a.announcementId = :announcementId')
            ->andWhere('a.type = :type')
            ->andWhere('a.expiresAt > :now')
            ->setParameter('user', $user)
            ->setParameter('announcementId', $announcementId)
            ->setParameter('type', $type)
            ->setParameter('now', new \DateTimeImmutable())
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
