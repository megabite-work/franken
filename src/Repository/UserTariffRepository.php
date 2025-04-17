<?php

namespace App\Repository;

use App\Entity\User;
use App\Entity\UserTariff;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserTariff>
 */
class UserTariffRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserTariff::class);
    }

    public function findOneByNotExpired(User $user): ?UserTariff
    {
        return $this->createQueryBuilder('ut')
            ->select('ut')
            ->where('ut.expiresAt > :now')
            ->where('ut.used > 0')
            ->andWhere('ut.user = :user')
            ->setParameter('now', new \DateTimeImmutable())
            ->setParameter('user', $user)
            ->orderBy('ut.expiresAt', 'ASC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function resetExpiredUserTariffs(): void
    {
        $this->getEntityManager()->createQueryBuilder()
            ->update('App\Entity\UserTariff', 'ut')
            ->set('ut.used', 0)
            ->where('ut.expiresAt < :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->getQuery()
            ->execute();
    }
}
