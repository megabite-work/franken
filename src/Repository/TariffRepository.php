<?php

namespace App\Repository;

use App\Dto\Tariff\TariffQueryDto;
use App\Entity\Tariff;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Tariff>
 */
class TariffRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tariff::class);
    }

    public function findAllByQuery(TariffQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('t')
            ->select('t');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    private function filter(QueryBuilder $qb, TariffQueryDto $dto): QueryBuilder
    {
        if ($dto->title) {
            $qb->andWhere('LOWER(t.title) LIKE LOWER(:title)')
                ->setParameter('title', "%{$dto->title}%");
        }
        if ($dto->billingCycle) {
            $qb->andWhere('t.billingCycle = :billingCycle')
                ->setParameter('billingCycle', $dto->billingCycle);
        }

        return $qb;
    }
}
