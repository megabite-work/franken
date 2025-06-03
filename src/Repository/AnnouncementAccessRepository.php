<?php

namespace App\Repository;

use App\Entity\Announcement;
use App\Entity\AnnouncementAccess;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AnnouncementAccess>
 */
class AnnouncementAccessRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AnnouncementAccess::class);
    }

    public function hasAnnouncementAccess(Announcement $announcement, string|User $user): bool
    {
        $qb = $this->createQueryBuilder('a')
            ->select('1')
            ->where('a.announcement = :announcement');

        $user instanceof User ? $qb->andWhere('a.user = :user') : $qb->andWhere('a.deviceToken = :user');

        return (bool) $qb
            ->setParameter('user', $user)
            ->setParameter('announcement', $announcement)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
