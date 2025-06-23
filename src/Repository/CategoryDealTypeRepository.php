<?php

namespace App\Repository;

use App\Dto\CategoryDealType\CategoryDealTypeQueryDto;
use App\Entity\CategoryDealType;
use App\Enum\DealType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CategoryDealType>
 */
class CategoryDealTypeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CategoryDealType::class);
    }

    public function findAllByQuery(CategoryDealTypeQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('cdt')
            ->select('cdt', 'c')
            ->join('cdt.category', 'c');

        return $this
            ->filter($qb, $dto)
            ->getQuery()
            ->getResult();
    }

    public function findById(int $id): ?CategoryDealType
    {
        $dql = 'SELECT cdt, c
            FROM App\Entity\CategoryDealType cdt
            JOIN cdt.category c
            WHERE cdt.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findWithMainCategories(): array
    {
        $dql = 'SELECT cdt, c
            FROM App\Entity\CategoryDealType cdt
            JOIN cdt.category c
            WHERE c.parent IS NULL
            ORDER BY c.id ASC';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->getResult();
    }

    private function filter(QueryBuilder $qb, CategoryDealTypeQueryDto $dto): QueryBuilder
    {
        if ($dto->categoryId) {
            $qb->andWhere('c.id = :categoryId')
                ->setParameter('categoryId', $dto->categoryId);
        }
        if ($dto->dealType) {
            $qb->andWhere('cdt.dealType = :dealType')
                ->setParameter('dealType', DealType::from($dto->dealType));
        }
        if (null !== $dto->isActive) {
            $qb->andWhere('cdt.isActive = :isActive')
                ->setParameter('isActive', $dto->isActive);
        }

        return $qb;
    }
}
