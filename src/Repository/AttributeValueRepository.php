<?php

namespace App\Repository;

use App\Dto\AttributeValue\AttributeValueQueryDto;
use App\Entity\Attribute;
use App\Entity\AttributeValue;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AttributeValue>
 */
class AttributeValueRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AttributeValue::class);
    }

    public function findAllByQuery(AttributeValueQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('av')
            ->select('av');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function findById(int $id): ?AttributeValue
    {
        $dql = 'SELECT av, a
            FROM App\Entity\AttributeValue av
            JOIN av.attribute a
            WHERE av.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, AttributeValueQueryDto $dto): QueryBuilder
    {
        if ($dto->withAttribute) {
            $qb->addSelect('a')
                ->leftJoin('av.attribute', 'a');
        }
        if ($dto->attributeId) {
            $attribute = $this->getEntityManager()->getReference(Attribute::class, $dto->attributeId);
            $qb->andWhere('av.attribute = :attribute')
                ->setParameter('attribute', $attribute);
        }
        if ($dto->title) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->eq("JSONB_ILIKE(av.title, 'uz', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(av.title, 'ru', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(av.title, 'uzc', :title)", 'TRUE')
            ))->setParameter('title', "%{$dto->title}%");
        }

        return $qb;
    }
}
