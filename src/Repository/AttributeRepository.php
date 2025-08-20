<?php

namespace App\Repository;

use App\Dto\Attribute\AttributeQueryDto;
use App\Entity\Attribute;
use App\Entity\Category;
use App\Enum\DealType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Attribute>
 */
class AttributeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Attribute::class);
    }

    public function findAllByQuery(AttributeQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('a')
            ->select('a')
            ->leftJoin('a.attributeCategoryDealTypes', 'acd');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function findById(int $id): ?Attribute
    {
        $dql = 'SELECT a, av
            FROM App\Entity\Attribute a
            LEFT JOIN a.attributeValues av
            WHERE a.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findByIdWithAttributeCategoryDealTypes(int $id): ?Attribute
    {
        $dql = 'SELECT a, acd, c, av
            FROM App\Entity\Attribute a
            LEFT JOIN a.attributeCategoryDealTypes acd
            LEFT JOIN acd.category c
            LEFT JOIN a.attributeValues av
            WHERE a.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, AttributeQueryDto $dto): QueryBuilder
    {
        if ($dto->categoryId) {
            $category = $this->getEntityManager()->getReference(Category::class, $dto->categoryId);
            $qb->andWhere('acs.category = :category')
                ->setParameter('category', $category);
        }
        if ($dto->dealType) {
            $qb->andWhere('acs.dealType = :dealType')
                ->setParameter('dealType', DealType::from($dto->dealType));
        }
        if ($dto->title) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->eq("JSONB_ILIKE(a.title, 'uz', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(a.title, 'ru', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(a.title, 'uzc', :title)", 'TRUE')
            ))->setParameter('title', "%{$dto->title}%");
        }

        return $qb;
    }
}
