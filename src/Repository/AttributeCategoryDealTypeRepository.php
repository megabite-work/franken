<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\AttributeCategoryDealType\AttributeCategoryDealTypeQueryDto;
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

    public function findAllByQuery(AttributeCategoryDealTypeQueryDto $dto): Paginator
    {
        $qb = $this->findAllQueryBuilder()->andWhere('acd.isActive = true');
        $qb = $this->clientFilter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findAllForAdminByQuery(AttributeCategoryDealTypeQueryDto $dto): Paginator
    {
        $qb = $this->findAllQueryBuilder();
        $qb = $this->adminFilter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function getLastPositionByType(Category $category, DealType $dealType, string $viewType): ?int
    {
        $result = $this->createQueryBuilder('acd')
            ->select('MAX(acd.position) as maxPosition')
            ->where('acd.viewType = :viewType')
            ->setParameter('viewType', $viewType)
            ->andWhere('acd.category = :category')
            ->setParameter('category', $category)
            ->andWhere('acd.dealType = :dealType')
            ->setParameter('dealType', $dealType)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? (int) $result + 1 : 1;
    }

    public function findByIdWithAttribute(int $id): ?AttributeCategoryDealType
    {
        $dql = 'SELECT acd, a
            FROM App\Entity\AttributeCategoryDealType acd
            LEFT JOIN acd.attribute a
            WHERE acd.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function findAllQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('acd')
            ->select('acd', 'a')
            ->leftJoin('acd.attribute', 'a')
            ->leftJoin('acd.category', 'c');
    }

    private function clientFilter(QueryBuilder $qb, AttributeCategoryDealTypeQueryDto $dto): QueryBuilder
    {
        if ($dto->viewType) {
            $qb->andWhere('acd.viewType = :viewType')
                ->setParameter('viewType', $dto->viewType);
        }

        return $this->filter($qb, $dto);
    }

    private function adminFilter(QueryBuilder $qb, AttributeCategoryDealTypeQueryDto $dto): QueryBuilder
    {
        if ($dto->viewType && in_array($dto->viewType, [AttributeCategoryDealType::VIEW_TYPE_PRICE, AttributeCategoryDealType::VIEW_TYPE_LOCATION], true)) {
            $qb->andWhere('acd.viewType = :viewType')
                ->setParameter('viewType', $dto->viewType);
        } else {
            $qb->andWhere('acd.viewType IN (:viewTypes)')
                ->setParameter('viewTypes', [AttributeCategoryDealType::VIEW_TYPE_MAIN, AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL])
                ->addOrderBy('acd.viewType', 'DESC');
        }

        return $this->filter($qb, $dto);
    }

    private function filter(QueryBuilder $qb, AttributeCategoryDealTypeQueryDto $dto): QueryBuilder
    {
        if ($dto->categoryId) {
            $qb->andWhere('c.id = :cid')
                ->setParameter('cid', $dto->categoryId);
        }
        if ($dto->dealType) {
            $qb->andWhere('acd.dealType = :dealType')
                ->setParameter('dealType', DealType::from($dto->dealType));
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
        $qb->addOrderBy('acd.position', $dto->sort);

        return $qb;
    }
}
