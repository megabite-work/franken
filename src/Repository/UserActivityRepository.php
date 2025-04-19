<?php

namespace App\Repository;

use App\Entity\User;
use App\Entity\UserActivity;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserActivity>
 */
class UserActivityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserActivity::class);
    }

    public function findLastStartedActivity(User $user): ?UserActivity
    {
        return $this->createQueryBuilder('uda')
            ->where('uda.user = :user')
            ->andWhere('uda.endedAt IS NULL')
            ->orderBy('uda.startedAt', 'DESC')
            ->setMaxResults(1)
            ->setParameter('user', $user)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function getTotalUsagePerDay(User $user, \DateTimeInterface $date): int
    {
        return $this->createQueryBuilder('uda')
            ->select('SUM(uda.durationInSeconds)')
            ->where('uda.user = :user')
            ->andWhere('DATE(uda.startedAt) = :date')
            ->setParameter('user', $user)
            ->setParameter('date', $date->format('Y-m-d'))
            ->getQuery()
            ->getSingleScalarResult() ?? 0;
    }
}
