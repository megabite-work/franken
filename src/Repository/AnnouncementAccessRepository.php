<?php

namespace App\Repository;

use App\Entity\AnnouncementAccess;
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

    public function findByUserId(int $userId): array
    {
        return $this
            ->getEntityManager()
            ->createQuery(
                'SELECT aa, a
                FROM App\Entity\AnnouncementAccess aa
                JOIN aa.user u
                JOIN aa.announcement a
                WHERE u.id = :userId'
            )
            ->setParameter('userId', $userId)
            ->getResult();
    }
}
