<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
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

    public function markExpiredTariffsAsInactive(): void
    {
        $this->getEntityManager()->createQueryBuilder()
            ->update('App\Entity\Tariff', 't')
            ->set('t.isActive', false)
            ->where('ut.expiresAt IS NOT NULL')
            ->andWhere('ut.expiresAt < :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->getQuery()
            ->execute();
    }

    public function findAllByQueryForAdmin(TariffQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('t')
            ->select('t');
        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findAllByQuery(TariffQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('t')
            ->select('t')
            ->where('t.isActive = true')
            ->andWhere('t.expiresAt IS NULL OR t.expiresAt > :now')
            ->setParameter('now', new \DateTimeImmutable());
        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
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
        if ($dto->types) {
            $qb->andWhere('t.type IN (:type)')
                ->setParameter('type', $dto->types);
        }
        $qb->orderBy('t.type', 'ASC')->addOrderBy('t.limit', 'ASC');

        return $qb;
    }
}
