<?php

namespace App\Repository;

use App\Dto\UserFavorite\UserFavoriteQueryDto;
use App\Entity\User;
use App\Entity\UserFavorite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

/**
 * @extends ServiceEntityRepository<UserFavorite>
 */
class UserFavoriteRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry,
        #[CurrentUser] private User $user
    ) {
        parent::__construct($registry, UserFavorite::class);
    }

    public function findAllByQuery(UserFavoriteQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('uf')
            ->select('uf')
            ->where('uf.type = :type')
            ->where('uf.user = :user')
            ->setParameter('user', $this->user)
            ->setParameter('type', $dto->type);
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    private function filter(QueryBuilder $qb, UserFavoriteQueryDto $dto): QueryBuilder
    {
        if ($dto->title) {
            $qb->andWhere('uf.title LIKE :title')
                ->setParameter('title', '%' . $dto->title . '%');
        }
        if ($dto->isActive) {
            $qb->andWhere('uf.isActive = :isActive')
                ->setParameter('isActive', $dto->isActive);
        }

        return $qb;
    }
}
