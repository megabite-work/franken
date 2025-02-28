<?php

namespace App\Repository;

use App\Dto\Value\ValueQueryDto;
use App\Entity\Attribute;
use App\Entity\Value;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Value>
 */
class ValueRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Value::class);
    }

    public function findAllByQuery(ValueQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('v')
            ->select('v');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function findById(int $id): ?Value
    {
        $dql = 'SELECT v, a
            FROM App\Entity\Value v
            JOIN v.attribute a
            WHERE v.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, ValueQueryDto $dto): QueryBuilder
    {
        if ($dto->withAttribute) {
            $qb->addSelect('a')
                ->leftJoin('v.attribute', 'a');
        }
        if ($dto->attributeId) {
            $attribute = $this->getEntityManager()->getReference(Attribute::class, $dto->attributeId);
            $qb->andWhere('v.attribute = :attribute')
                ->setParameter('attribute', $attribute);
        }
        if ($dto->title) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->like("(v.title->>'uz')", ':title'),
                $qb->expr()->like("(v.title->>'ru')", ':title'),
                $qb->expr()->like("(v.title->>'en')", ':title')
            ))->setParameter('title', '%' . $dto->title . '%');
        }

        return $qb;
    }
}
