<?php

namespace App\Repository;

use App\Dto\Category\CategoryQueryDto;
use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Category>
 */
class CategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Category::class);
    }

    public function findAllByQuery(CategoryQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('c')
            ->select('c');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function findById(int $id): ?Category
    {
        $dql = 'SELECT c, p, ch
            FROM App\Entity\Category c
            LEFT JOIN c.parent p
            LEFT JOIN c.childrens ch
            WHERE c.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findByIdWithParent(int $id): ?Category
    {
        $dql = 'SELECT c, p
            FROM App\Entity\Category c
            LEFT JOIN c.parent p
            WHERE c.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, CategoryQueryDto $dto): QueryBuilder
    {
        if ($dto->withTrashed) {
            $this->getEntityManager()->getFilters()->disable('softdeleteable');
        }
        if ($dto->withParent) {
            $qb->addSelect('p')
                ->leftJoin('c.parent', 'p');
        }
        if ($dto->withChildrens) {
            $qb->addSelect('ch')
                ->leftJoin('c.childrens', 'ch');
        }
        if ($dto->parentId) {
            $parent = $this->getEntityManager()->getReference(Category::class, $dto->parentId);
            $qb->andWhere('c.parent = :parent')
                ->setParameter('parent', $parent);
        }
        if ($dto->title) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->eq("JSONB_ILIKE(c.title, 'uz', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(c.title, 'ru', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(c.title, 'uzc', :title)", 'TRUE')
            ))->setParameter('title', "%{$dto->title}%");
        }

        return $qb;
    }
}
