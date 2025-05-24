<?php

namespace App\Repository;

use App\Dto\CategoryServiceEntity\CategoryServiceEntityQueryDto;
use App\Entity\CategoryServiceEntity;
use App\Entity\Service;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CategoryServiceEntity>
 */
class CategoryServiceEntityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CategoryServiceEntity::class);
    }

    public function findAllByQuery(CategoryServiceEntityQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('cse')
            ->select('cse', 'c', 's')
            ->join('cse.category', 'c')
            ->join('cse.service', 's');

        return $this->filter($qb, $dto)->getQuery()->getResult();
    }

    public function findById(int $id): ?CategoryServiceEntity
    {
        $dql = 'SELECT cse, c, s
            FROM App\Entity\CategoryServiceEntity cse
            JOIN cse.category c
            JOIN cse.service s
            WHERE cse.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findMainServices(): array
    {
        $dql = 'SELECT cse, c, s
            FROM App\Entity\CategoryServiceEntity cse
            JOIN cse.category c
            JOIN cse.service s
            WHERE s.type = :typeOf
            ORDER BY c.id ASC';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('typeOf', Service::TYPE_MAIN)
            ->getResult();
    }

    private function filter(QueryBuilder $qb, CategoryServiceEntityQueryDto $dto): QueryBuilder
    {
        if ($dto->categoryId) {
            $qb->andWhere('c.id = :categoryId')
                ->setParameter('categoryId', $dto->categoryId);
        }
        if ($dto->serviceId) {
            $qb->andWhere('s.id = :serviceId')
                ->setParameter('serviceId', $dto->serviceId);
        }
        if ($dto->isActive !== null) {
            $qb->andWhere('cse.isActive = :isActive')
                ->setParameter('isActive', $dto->isActive);
        }

        return $qb;
    }
}
