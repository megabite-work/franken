<?php

namespace App\Repository;

use App\Dto\Service\ServiceQueryDto;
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
        $dql = 'SELECT s, c
            FROM App\Entity\Service s
            LEFT JOIN s.categories c
            WHERE a.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, ServiceQueryDto $dto): QueryBuilder
    {
        if ($dto->withCategories) {
            $qb->addSelect('c')
                ->leftJoin('s.categories', 'c');
        }
        if ($dto->isMain) {
            $qb->andWhere('s.isMain = :isMain')
                ->setParameter('isMain', $dto->isMain);
        }
        if ($dto->categoryId) {
            $category = $this->getEntityManager()->getReference('App\Entity\Category', $dto->categoryId);
            $qb->andWhere('s.categories = :category')
                ->setParameter('category', $category);
        }
        if ($dto->title) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->like("(s.title->>'uz')", ':title'),
                $qb->expr()->like("(s.title->>'ru')", ':title'),
                $qb->expr()->like("(s.title->>'en')", ':title')
            ))->setParameter('title', '%' . $dto->title . '%');
        }

        return $qb;
    }
}
