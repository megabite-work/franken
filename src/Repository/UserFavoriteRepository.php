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

    public function findAllSearchByQuery(UserFavoriteQueryDto $dto, User $user): array
    {
        $qb = $this->createQueryBuilder('uf')
            ->select('uf')
            ->where('uf.type = :type')
            ->andWhere('uf.user = :user')
            ->setParameter('user', $user)
            ->setParameter('type', $dto->type);
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function findAnnouncementIdsByUserAndType(string $type, ?User $user = null): array
    {
        return $this->createQueryBuilder('uf')
            ->select('uf.id')
            ->where('uf.user = :user')
            ->andWhere('uf.type = :type')
            ->andWhere('uf.announcementId IS NOT NULL')
            ->setParameter('user', $user)
            ->setParameter('type', $type)
            ->getQuery()
            ->getResult();
    }

    private function filter(QueryBuilder $qb, UserFavoriteQueryDto $dto): QueryBuilder
    {
        if ($dto->title) {
            $qb->andWhere('uf.title LIKE :title')
                ->setParameter('title', "%{$dto->title}%");
        }
        if ($dto->isActive) {
            $qb->andWhere('uf.isActive = :isActive')
                ->setParameter('isActive', $dto->isActive);
        }
        if ($dto->autoNotify) {
            $qb->andWhere('uf.autoNotify = :autoNotify')
                ->setParameter('autoNotify', $dto->autoNotify);
        }

        return $qb;
    }
}
