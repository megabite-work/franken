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
        if ($dto->type) {
            if (\in_array($dto->type, [Tariff::TYPE_POST, Tariff::TYPE_TOP], true)) {
                $qb->andWhere('t.type IN (:type)')
                    ->setParameter('type', [Tariff::TYPE_POST, Tariff::TYPE_TOP]);
            } else {
                $qb->andWhere('t.type = :type')
                    ->setParameter('type', $dto->type);
            }
        }

        return $qb;
    }

    public function markExpiredTariffsAsInactive(): void
    {
        $this->getEntityManager()->createQueryBuilder()
            ->update('App\Entity\Tariff', 't')
            ->set('t.used', 0)
            ->where('ut.expiresAt IS NOT NULL')
            ->andWhere('ut.expiresAt < :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->getQuery()
            ->execute();
    }
}
