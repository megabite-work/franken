<?php

namespace App\Repository;

use App\Entity\AnnouncementHistory;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AnnouncementHistory>
 */
class AnnouncementHistoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AnnouncementHistory::class);
    }

    public function getLastPriceByAnnouncement(int $announcmentId): float
    {
        return $this
            ->getEntityManager()
            ->createQuery(
                'SELECT ah
                FROM App\Entity\AnnouncementHistory ah
                JOIN ah.announcement a
                WHERE a.id = :aId
                AND ah.type = :type
                ORDER BY ah.id DESC'
            )
            ->setParameter('aId', $announcmentId)
            ->setParameter('type', AnnouncementHistory::TYPE_PRICE)
            ->setMaxResults(1)
            ->getOneOrNullResult()
            ?->getPrice() ?? 0;
    }
}
