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

    public function findAllByQuery(RealEstateAnnouncementQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('rea')
            ->select('rea');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function findById(int $id): ?RealEstateAnnouncement
    {
        $dql = 'SELECT rea, c, s, u
            FROM App\Entity\RealEstateAnnouncement rea
            JOIN rea.category c
            JOIN rea.service s
            JOIN rea.user u
            WHERE rea.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, RealEstateAnnouncementQueryDto $dto): QueryBuilder
    {
        if ($dto->categoryId) {
            $category = $this->getEntityManager()->getReference('App\Entity\Category', $dto->categoryId);
            $qb->andWhere('rea.category = :category')
                ->setParameter('category', $category);
        }
        if ($dto->serviceId) {
            $service = $this->getEntityManager()->getReference('App\Entity\Service', $dto->serviceId);
            $qb->andWhere('rea.service = :service')
                ->setParameter('service', $service);
        }

        return $qb;
    }
}
