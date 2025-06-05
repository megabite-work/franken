<?php

namespace App\Repository;

use App\Dto\UserTransaction\UserTransactionQueryDto;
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

    public function findAllByQuery(UserTransactionQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('ut')
            ->select('ut', 't', 'a')
            ->leftJoin('ut.tariff', 't')
            ->leftJoin('ut.announcement', 'a')
            ->join('ut.user', 'u')
            ->where('u.id = :userId')
            ->setParameter('userId', $dto->userId);

        return $this
            ->filter($qb, $dto)
            ->getQuery()
            ->getResult();
    }

    public function findById(int $id): ?UserTransaction
    {
        return $this
            ->getEntityManager()
            ->createQuery(
                'SELECT ut, t, a
                FROM App\Entity\UserTransaction ut
                LEFT JOIN ut.tariff t
                LEFT JOIN ut.announcement a
                WHERE ut.id = :id'
            )
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, UserTransactionQueryDto $dto): QueryBuilder
    {
        if ($dto->type) {
            $qb->andWhere('ut.type = :type')
                ->setParameter('type', $dto->type);
        }
        if ($dto->status) {
            $qb->andWhere('ut.status = :status')
                ->setParameter('status', $dto->status);
        }

        return $qb;
    }
}
