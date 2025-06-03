<?php

namespace App\Repository;

use App\Dto\UserFavorite\UserFavoriteQueryDto;
use App\Entity\User;
use App\Entity\UserFavorite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserFavorite>
 */
class UserFavoriteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserFavorite::class);
    }

    public function findAllFavoritesByUser(User $user, bool $isSearch = false): array
    {
        $qb = $this->createQueryBuilder('uf')
            ->select('uf');

        if ($isSearch) {
            $qb->where('uf.announcement IS NULL');
        } else {
            $qb->addSelect('a')
                ->join('uf.announcement', 'a')
                ->where('uf.announcement IS NOT NULL');
        }

        return $qb->andWhere('uf.user = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();
    }

    public function findAnnouncementIdsByUserAndType(User $user): array
    {
        return $this->createQueryBuilder('uf')
            ->select('uf.id')
            ->where('uf.announcement IS NOT NULL')
            ->andWhere('uf.user = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();
    }
}
