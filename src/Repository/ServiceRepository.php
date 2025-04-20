<?php

namespace App\Repository;

use App\Dto\Service\ServiceQueryDto;
use App\Dto\Service\ServiceRequestDto;
use App\Entity\Category;
use App\Entity\Service;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Service>
 */
class ServiceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Service::class);
    }

    public function findAllByQuery(ServiceQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('s')
            ->select('s');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function findById(int $id): ?Service
    {
        $dql = 'SELECT s, acs, c, a
            FROM App\Entity\Service s
            JOIN s.attributeCategoryServices acs
            JOIN acs.category c
            LEFT JOIN acs.attribute a
            WHERE s.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function sync(int $serviceId, array $categoryIds): array
    {
        $idsToDelete = $this->getEntityManager()->createQuery(
            'SELECT a.id FROM App\Entity\AttributeCategoryService a
                JOIN a.category c
                JOIN a.service s
                WHERE s.id = :serviceId 
                AND a.attribute IS NULL 
                AND c.id NOT IN (:categoryIds)'
        )
            ->setParameter('serviceId', $serviceId)
            ->setParameter('categoryIds', $categoryIds)
            ->getResult();

        if (!empty($idsToDelete)) {
            $this->getEntityManager()
                ->createQuery(
                    'DELETE FROM App\Entity\AttributeCategoryService a WHERE a.id IN (:ids)'
                )
                ->setParameter('ids', \array_column($idsToDelete, 'id'))
                ->execute();
        }

        return \array_column($this->getEntityManager()->createQuery(
            'SELECT c.id 
            FROM App\Entity\AttributeCategoryService a
            JOIN a.category c
            JOIN a.service s
            WHERE s.id = :serviceId AND a.attribute IS NULL'
        )
            ->setParameter('serviceId', $serviceId)
            ->getResult(), 'id');
    }

    private function filter(QueryBuilder $qb, ServiceQueryDto $dto): QueryBuilder
    {
        if ($dto->withTrashed) {
            $this->getEntityManager()->getFilters()->disable('softdeleteable');
        }
        if ($dto->isMain !== null) {
            $qb->andWhere('s.isMain = :isMain')
                ->setParameter('isMain', $dto->isMain);
        }
        if ($dto->isActive !== null) {
            $qb->andWhere('s.isActive = :isActive')
                ->setParameter('isActive', $dto->isActive);
        }
        if ($dto->categoryId) {
            $category = $this->getEntityManager()->getReference(Category::class, $dto->categoryId);
            $qb->join('s.attributeCategoryServices', 'acs')
                ->andWhere('acs.category = :category')
                ->setParameter('category', $category);
        }
        if ($dto->title) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->eq("JSONB_ILIKE(s.title, 'uz', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(s.title, 'ru', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(s.title, 'uzc', :title)", 'TRUE')
            ))->setParameter('title', "%{$dto->title}%");
        }

        return $qb;
    }
}
