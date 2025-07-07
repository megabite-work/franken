<?php

namespace App\Repository;

use App\Entity\Announcement;
use App\Entity\ModerationHistory;
use App\Entity\Staff;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ModerationHistory>
 */
class ModerationHistoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ModerationHistory::class);
    }

    public function findLastPendingByModeratorAndAnnouncement(Announcement $announcement, Staff $moderator): ?ModerationHistory
    {
        return $this->createQueryBuilder('m')
            ->select('m')
            ->andWhere('m.announcement = :announcement')
            ->andWhere('m.moderator = :moderator')
            ->andWhere('m.status = :status')
            ->andWhere('m.finishedAt IS NULL')
            ->setParameter('announcement', $announcement)
            ->setParameter('moderator', $moderator)
            ->setParameter('status', ModerationHistory::STATUS_PENDING)
            ->orderBy('m.id', 'DESC')
            ->getQuery()
            ->getOneOrNullResult();
    }
}
