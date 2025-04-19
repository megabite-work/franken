<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function findAllByQuery(): array
    {
        $dql = 'SELECT u, i, rea, uca, re, uc, s, ut
            FROM App\Entity\User u
            LEFT JOIN u.identification i
            LEFT JOIN u.realEstateAnnouncements rea
            LEFT JOIN u.userCarAnnouncements uca
            LEFT JOIN u.realEstates re
            LEFT JOIN u.userCars uc
            LEFT JOIN u.services s
            LEFT JOIN u.userTransactions ut';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->getResult();
    }

    public function findById(int $id)
    {
        $dql = 'SELECT u, i, rea, uca, re, uc, s, ut
            FROM App\Entity\User u
            LEFT JOIN u.identification i
            LEFT JOIN u.realEstateAnnouncements rea
            LEFT JOIN u.userCarAnnouncements uca
            LEFT JOIN u.realEstates re
            LEFT JOIN u.userCars uc
            LEFT JOIN u.services s
            LEFT JOIN u.userTransactions ut
            WHERE u.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }
}
