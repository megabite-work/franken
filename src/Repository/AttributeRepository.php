<?php

namespace App\Repository;

use App\Dto\Attribute\AttributeQueryDto;
use App\Entity\Attribute;
use App\Entity\Category;
use App\Entity\Service;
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
            ->leftJoin('a.attributeCategoryServices', 'acs');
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

    public function findByIdWithAttributeCategoryServices(int $id): ?Attribute
    {
        $dql = 'SELECT a, acs, c, s
            FROM App\Entity\Attribute a
            LEFT JOIN a.attributeCategoryServices acs
            LEFT JOIN acs.category c
            LEFT JOIN acs.service s
            WHERE a.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, AttributeQueryDto $dto): QueryBuilder
    {
        if ($dto->withAttributeValues) {
            $qb->addSelect('av')
                ->leftJoin('a.attributeValues', 'av');
        }
        if ($dto->type) {
            $qb->andWhere('a.type = :type')
                ->setParameter('type', $dto->type);
        }
        if ($dto->categoryId) {
            $category = $this->getEntityManager()->getReference(Category::class, $dto->categoryId);
            $qb->andWhere('acs.category = :category')
                ->setParameter('category', $category);
        }
        if ($dto->serviceId) {
            $service = $this->getEntityManager()->getReference(Service::class, $dto->serviceId);
            $qb->andWhere('acs.service = :service')
                ->setParameter('service', $service);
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
