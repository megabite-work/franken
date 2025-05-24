<?php

namespace App\Repository;

use App\Dto\Attribute\AttributeQueryDto;
use App\Entity\AttributeCategoryService;
use App\Entity\Category;
use App\Entity\Service;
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
            ->leftJoin('acs.service', 's')
            ->where('c.id = :cid')
            ->setParameter('cid', $dto->categoryId);
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function getLastPositionByType(Category $category, Service $service, string $type): ?int
    {
        $result = $this->createQueryBuilder('acs')
            ->select('MAX(acs.position) as maxPosition')
            ->where('acs.type = :type')
            ->setParameter('type', $type)
            ->andWhere('acs.category = :category')
            ->setParameter('category', $category)
            ->andWhere('acs.service = :service')
            ->setParameter('service', $service)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? (int) $result + 1 : 1;
    }

    private function filter(QueryBuilder $qb, AttributeQueryDto $dto): QueryBuilder
    {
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
