<?php

namespace App\Repository;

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

    public function getLastPositionByType(Category $category, DealType $dealType, string $type): ?int
    {
        $result = $this->createQueryBuilder('acs')
            ->select('MAX(acs.position) as maxPosition')
            ->where('acs.type = :type')
            ->setParameter('type', $type)
            ->andWhere('acs.category = :category')
            ->setParameter('category', $category)
            ->andWhere('acs.dealType = :dealType')
            ->setParameter('dealType', $dealType)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? (int) $result + 1 : 1;
    }

    private function filter(QueryBuilder $qb, AttributeQueryDto $dto): QueryBuilder
    {
        if ($dto->dealType) {
            $qb->andWhere('acs.dealType = :dealType')
                ->setParameter('dealType', DealType::from($dto->dealType));
        }
        if ($dto->viewType) {
            $qb->andWhere('acs.type = :viewType')
                ->setParameter('viewType', $dto->viewType);
        }
        if (null !== $dto->isActive) {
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
