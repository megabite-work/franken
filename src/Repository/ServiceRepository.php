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

    private function filter(QueryBuilder $qb, ServiceQueryDto $dto): QueryBuilder
    {
        $qb->andWhere('s.type IN (:types)')
            ->setParameter('types', [Service::TYPE_MANAGEMENT, Service::TYPE_SALE]);
        if ($dto->type) {
            $qb->andWhere('s.type = :type')
                ->setParameter('type', $dto->type);
        }
        if ($dto->isActive !== null) {
            $qb->andWhere('s.isActive = :isActive')
                ->setParameter('isActive', $dto->isActive);
        }
        if ($dto->categoryId) {
            $category = $this->getEntityManager()->getReference(Category::class, $dto->categoryId);
            $qb->join('s.categoryServiceEntities', 'cse')
                ->andWhere('cse.category = :category')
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
