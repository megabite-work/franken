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
        $start = (new \DateTimeImmutable())->setTime(0, 0, 0);
        $end = (new \DateTimeImmutable())->setTime(23, 59, 59);
        
        return $this->createQueryBuilder('uda')
            ->where('uda.user = :user')
            ->andWhere('uda.createdAt BETWEEN :start AND :end')
            ->setParameter('user', $user)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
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
