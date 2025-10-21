<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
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

    public function findAllByQuery(UserTransactionQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('ut')
            ->select('ut', 't', 'a')
            ->leftJoin('ut.tariff', 't')
            ->leftJoin('ut.announcement', 'a')
            ->join('ut.user', 'u')
            ->orderBy('ut.id', 'DESC');
        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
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

    public function getSummaryByUser(int $userId): array
    {
        $sql = "SELECT 
                COALESCE(SUM(CASE WHEN type = :input THEN amount END), 0) as totalInputAmount,
                COALESCE(SUM(CASE WHEN type = :output THEN amount END), 0) as totalOutputAmount,
                COALESCE(SUM(CASE WHEN type = :reserved THEN amount END), 0) as totalReservedAmount,
                COUNT(*) as count
            FROM user_transaction
            WHERE user_id = :userId AND status = :status";

        return $this
            ->getEntityManager()
            ->getConnection()
            ->executeQuery($sql, [
                'userId' => $userId,
                'input' => UserTransaction::INPUT,
                'output' => UserTransaction::OUTPUT,
                'reserved' => UserTransaction::RESERVED,
                'status' => UserTransaction::STATUS_SUCCESS
            ])
            ->fetchAssociative();
    }

    private function filter(QueryBuilder $qb, UserTransactionQueryDto $dto): QueryBuilder
    {
        if ($dto->userId) {
            $qb->andWhere('u.id = :userId')
                ->setParameter('userId', $dto->userId);
        }
        if ($dto->type) {
            $qb->andWhere('ut.type = :type')
                ->setParameter('type', $dto->type);
        }
        if ($dto->why) {
            $qb->andWhere('t.type = :why')
                ->setParameter('why', $dto->why);
        }
        if ($dto->status) {
            $qb->andWhere('ut.status = :status')
                ->setParameter('status', $dto->status);
        }
        if ($dto->from) {
            $qb->andWhere('ut.createdAt >= :from')->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('ut.createdAt <= :to')->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }

        return $qb;
    }
}
