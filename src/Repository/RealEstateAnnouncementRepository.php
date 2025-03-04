<?php

namespace App\Repository;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Entity\RealEstateAnnouncement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RealEstateAnnouncement>
 */
class RealEstateAnnouncementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RealEstateAnnouncement::class);
    }

    // public function findAllByQuery(RealEstateAnnouncementQueryDto $dto): array
    // {
    //     $qb = $this->createQueryBuilder('a')
    //         ->select('a');
    //     $qb = $this->filter($qb, $dto);

    //     return $qb->getQuery()->getResult();
    // }

    // public function findById(int $id): ?RealEstateAnnouncement
    // {
    //     $dql = 'SELECT a, c
    //         FROM App\Entity\RealEstateAnnouncement a
    //         LEFT JOIN a.categories c
    //         WHERE a.id = :id';

    //     return $this->getEntityManager()
    //         ->createQuery($dql)
    //         ->setParameter('id', $id)
    //         ->getOneOrNullResult();
    // }

    // public function findByIdWithCategoriesAndRealEstateAnnouncementValues(int $id): ?RealEstateAnnouncement
    // {
    //     $dql = 'SELECT a, c, av
    //         FROM App\Entity\RealEstateAnnouncement a
    //         LEFT JOIN a.categories c
    //         LEFT JOIN a.attributeValues av
    //         WHERE c.id = :id';

    //     return $this->getEntityManager()
    //         ->createQuery($dql)
    //         ->setParameter('id', $id)
    //         ->getOneOrNullResult();
    // }

    // private function filter(QueryBuilder $qb, RealEstateAnnouncementQueryDto $dto): QueryBuilder
    // {
    //     if ($dto->withCategories) {
    //         $qb->addSelect('c')
    //             ->leftJoin('a.categories', 'c');
    //     }
    //     if ($dto->withRealEstateAnnouncementValues) {
    //         $qb->addSelect('av')
    //             ->leftJoin('a.attributeValues', 'av');
    //     }
    //     if ($dto->type) {
    //         $qb->andWhere('a.type = :type')
    //             ->setParameter('type', $dto->type);
    //     }
    //     if ($dto->categoryId) {
    //         $category = $this->getEntityManager()->getReference('App\Entity\Category', $dto->categoryId);
    //         $qb->andWhere('a.categories = :category')
    //             ->setParameter('category', $category);
    //     }
    //     if ($dto->title) {
    //         $qb->andWhere($qb->expr()->orX(
    //             $qb->expr()->like("(a.title->>'uz')", ':title'),
    //             $qb->expr()->like("(a.title->>'ru')", ':title'),
    //             $qb->expr()->like("(a.title->>'en')", ':title')
    //         ))->setParameter('title', '%' . $dto->title . '%');
    //     }

    //     return $qb;
    // }
}
