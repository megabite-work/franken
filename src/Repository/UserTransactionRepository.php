<?php

namespace App\Repository;

use App\Dto\UserTransaction\UserTransactionQueryDto;
use App\Entity\User;
use App\Entity\UserTransaction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserTransaction>
 */
class UserTransactionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserTransaction::class);
    }

    public function findAllByQuery(UserTransactionQueryDto $dto)
    {
        $user = $this->getEntityManager()->getReference(User::class, $dto->userId);
        $qb = $this->createQueryBuilder('ut');
        $qb->where('ut.user = :user')
            ->setParameter('user', $user);
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    private function filter(QueryBuilder $qb, UserTransactionQueryDto $dto): QueryBuilder
    {
        if ($dto->type) {
            $qb->andWhere('ut.type = :type')
                ->setParameter('type', $dto->type);
        }
        if ($dto->why) {
            $qb->andWhere('ut.why = :why')
                ->setParameter('why', $dto->why);
        }
        if ($dto->status) {
            $qb->andWhere('ut.status = :status')
                ->setParameter('status', $dto->status);
        }

        return $qb;
    }
}
