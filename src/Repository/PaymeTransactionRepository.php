<?php

namespace App\Repository;

use App\Entity\PaymeTransaction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PaymeTransaction>
 */
class PaymeTransactionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PaymeTransaction::class);
    }

    public function findByTransactionIdWithUserTransaction(int $transactionId): ?PaymeTransaction
    {
        return $this->createQueryBuilder('pt')
            ->select('pt', 'ut')
            ->join('pt.userTransaction', 'ut')
            ->andWhere('pt.transactionId = :transactionId')
            ->setParameter('transactionId', $transactionId)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    public function findByFromAndTo(int $from, int $to): array
    {
        return $this->createQueryBuilder('pt')
            ->select('pt', 'ut')
            ->join('pt.userTransaction', 'ut')
            ->andWhere('pt.createTime BETWEEN :from AND :to')
            ->setParameter('from', $from)
            ->setParameter('to', $to)
            ->getQuery()
            ->getResult()
        ;
    }
}
