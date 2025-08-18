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

    public function findOneNotExpired(User $user): ?UserTariff
    {
        return $this->createQueryBuilder('ut')
            ->select('ut, t')
            ->join('ut.tariff', 't')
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

    public function findByUser(User $user): ?array
    {
        return $this->createQueryBuilder('ut')
            ->select('ut', 't')
            ->join('ut.tariff', 't')
            ->where('ut.expiresAt > :now')
            ->andWhere('ut.user = :user')
            ->setParameter('now', new \DateTimeImmutable())
            ->setParameter('user', $user)
            ->orderBy('ut.expiresAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function resetUserTariffLimit(): void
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
