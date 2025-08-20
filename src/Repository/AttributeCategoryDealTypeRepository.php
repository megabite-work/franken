<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\Attribute\AttributeQueryDto;
use App\Entity\AttributeCategoryDealType;
use App\Entity\Category;
use App\Enum\DealType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AttributeCategoryDealType>
 */
class AttributeCategoryDealTypeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AttributeCategoryDealType::class);
    }

    public function findAllByQuery(AttributeQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('acd')
            ->select('acd', 'a', 'c')
            ->leftJoin('acd.attribute', 'a')
            ->leftJoin('acd.category', 'c')
            ->leftJoin('c.parent', 'cp')
            ->where('c.id = :cid OR cp.id = :cid')
            ->setParameter('cid', $dto->categoryId)
            ->orderBy('acd.id', $dto->sort);
        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function getLastPositionByType(Category $category, DealType $dealType, string $type): ?int
    {
        $result = $this->createQueryBuilder('acd')
            ->select('MAX(acd.position) as maxPosition')
            ->where('acd.type = :type')
            ->setParameter('type', $type)
            ->andWhere('acd.category = :category')
            ->setParameter('category', $category)
            ->andWhere('acd.dealType = :dealType')
            ->setParameter('dealType', $dealType)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? (int) $result + 1 : 1;
    }

    private function filter(QueryBuilder $qb, AttributeQueryDto $dto): QueryBuilder
    {
        if ($dto->dealType) {
            $qb->andWhere('acd.dealType = :dealType')
                ->setParameter('dealType', DealType::from($dto->dealType));
        }
        if ($dto->viewType && in_array($dto->viewType, [AttributeCategoryDealType::TYPE_PRICE, AttributeCategoryDealType::TYPE_LOCATION], true)) {
            $qb->andWhere('acd.type = :viewType')
                ->setParameter('viewType', $dto->viewType);
        } else {
            $qb->andWhere('acd.type IN (:viewTypes)')
                ->setParameter('viewTypes', [AttributeCategoryDealType::TYPE_MAIN, AttributeCategoryDealType::TYPE_ADDITIONAL]);
        }
        if (null !== $dto->isActive) {
            $qb->andWhere('acd.isActive = :isActive')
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
