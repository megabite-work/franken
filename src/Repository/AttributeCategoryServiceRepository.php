<?php

namespace App\Repository;

use App\Dto\Attribute\AttributeQueryDto;
use App\Entity\AttributeCategoryService;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AttributeCategoryService>
 */
class AttributeCategoryServiceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AttributeCategoryService::class);
    }

    public function findAllByQuery(AttributeQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('acs')
            ->select('acs', 'a', 'c', 's')
            ->leftJoin('acs.attribute', 'a')
            ->leftJoin('acs.category', 'c')
            ->leftJoin('acs.service', 's');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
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
            $qb->andWhere('c.id = :cid')
                ->setParameter('cid', $dto->categoryId);
        }
        if ($dto->serviceId) {
            $qb->andWhere('s.id = :sid')
                ->setParameter('sid', $dto->serviceId);
        }
        if ($dto->viewType) {
            $qb->andWhere('acs.type = :viewType')
                ->setParameter('viewType', $dto->viewType);
        }
        if ($dto->isActive !== null) {
            $qb->andWhere('acs.isActive = :isActive')
                ->setParameter('isActive', $dto->isActive);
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
