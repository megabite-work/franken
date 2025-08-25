<?php

namespace App\Repository;

use App\Dto\Category\CategoryQueryDto;
use App\Entity\Category;
use App\Entity\UserCar;
use App\Enum\AnnouncementType;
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

        return $this
            ->filter($qb, $dto)
            ->getQuery()
            ->getResult();
    }

    public function GetAllCategoriesForParameters(AnnouncementType $type): array
    {
        $dql = 'SELECT c
            FROM App\Entity\Category c
            WHERE c.parent IS NOT NULL AND c.type = :type';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('type', $type)
            ->getResult();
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

    public function getCategoryByRealEstateName(string $name): ?Category
    {
        $qb = $this->createQueryBuilder('c');

        return $qb->select('c')
            ->where($qb->expr()->andX(
                $qb->expr()->eq('c.type', ':type'),
                $qb->expr()->orX(
                    $qb->expr()->eq("JSONB_ILIKE(c.title, 'uz', :title)", 'TRUE'),
                    $qb->expr()->eq("JSONB_ILIKE(c.title, 'ru', :title)", 'TRUE'),
                    $qb->expr()->eq("JSONB_ILIKE(c.title, 'uzc', :title)", 'TRUE')
                )
            ))
            ->setParameter('title', "%{$name}%")
            ->orWhere($qb->expr()->andX(
                $qb->expr()->eq('c.type', ':type'),
                $qb->expr()->orX(
                    $qb->expr()->eq("JSONB_TEXT(c.title, 'uz')", ':title2'),
                    $qb->expr()->eq("JSONB_TEXT(c.title, 'ru')", ':title2'),
                    $qb->expr()->eq("JSONB_TEXT(c.title, 'uzc')", ':title2')
                )
            ))
            ->setParameter('title2', "boshqa")
            ->setParameter('type', 'estate')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function getCategoryIdByCarType(int $type): ?Category
    {
        $qb = $this->createQueryBuilder('c');
        $name = UserCar::YHXBB_AUTO_TYPES[$type];

        return $qb->select('c')
            ->where($qb->expr()->andX(
                $qb->expr()->eq('c.type', ':type'),
                $qb->expr()->orX(
                    $qb->expr()->eq("JSONB_ILIKE(c.title, 'uz', :title)", 'TRUE'),
                    $qb->expr()->eq("JSONB_ILIKE(c.title, 'ru', :title)", 'TRUE'),
                    $qb->expr()->eq("JSONB_ILIKE(c.title, 'uzc', :title)", 'TRUE')
                )
            ))
            ->setParameter('title', "%{$name}%")
            ->orWhere($qb->expr()->andX(
                $qb->expr()->eq('c.type', ':type'),
                $qb->expr()->orX(
                    $qb->expr()->eq("JSONB_TEXT(c.title, 'uz')", ':title2'),
                    $qb->expr()->eq("JSONB_TEXT(c.title, 'ru')", ':title2'),
                    $qb->expr()->eq("JSONB_TEXT(c.title, 'uzc')", ':title2')
                )
            ))
            ->setParameter('title2', "boshqa")
            ->setParameter('type', 'car')
            ->setMaxResults(1)
            ->getQuery()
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
