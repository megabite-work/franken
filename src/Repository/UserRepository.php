<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\User\UserQueryDto;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Security\User\UserLoaderInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements UserLoaderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function loadUserByIdentifier(string $identifier): ?UserInterface
    {
        return $this
            ->getEntityManager()
            ->createQuery(
                'SELECT u 
                FROM App\Entity\User u 
                WHERE u.username = :identifier OR u.phone = :identifier'
            )
            ->setParameter('identifier', $identifier)
            ->getOneOrNullResult();
    }

    public function findAllByQuery(UserQueryDto $dto): Paginator
    {
        $dql = 'SELECT u, i
            FROM App\Entity\User u
            LEFT JOIN u.identification i';
        $qb = $this->getEntityManager()->createQuery($dql);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findById(int $id)
    {
        $dql = 'SELECT u, i, rea, uca, re, uc
            FROM App\Entity\User u
            LEFT JOIN u.identification i
            LEFT JOIN u.realEstateAnnouncements rea
            LEFT JOIN u.userCarAnnouncements uca
            LEFT JOIN u.realEstates re
            LEFT JOIN u.userCars uc
            LEFT JOIN u.userTariffs uc
            WHERE u.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findMe(int $id)
    {
        $dql = 'SELECT u, i
            FROM App\Entity\User u
            LEFT JOIN u.identification i
            LEFT JOIN u.realEstateAnnouncements rea
            LEFT JOIN u.userCarAnnouncements uca
            LEFT JOIN u.realEstates re
            LEFT JOIN u.userCars uc
            WHERE u.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }
}
