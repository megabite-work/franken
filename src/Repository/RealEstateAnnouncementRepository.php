<?php

namespace App\Repository;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Entity\RealEstateAnnouncement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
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
            ->select('rea', 'c', 's', 'u', 'o')
            ->join('rea.category', 'c')
            ->join('rea.service', 's')
            ->join('rea.user', 'u')
            ->leftJoin('rea.operator', 'o');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function findById(int $id): ?RealEstateAnnouncement
    {
        $dql = 'SELECT rea, c, s, u, o
            FROM App\Entity\RealEstateAnnouncement rea
            JOIN rea.category c
            JOIN rea.service s
            JOIN rea.user u
            LEFT JOIN rea.operator o
            WHERE rea.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, RealEstateAnnouncementQueryDto $dto): QueryBuilder
    {
        if ($dto->categoryIds) {
            $qb->andWhere('c.id IN (:categoryIds)')
                ->setParameter('categoryIds', $dto->categoryIds);
        }
        if ($dto->serviceId) {
            $qb->andWhere('s.id = :serviceId')
                ->setParameter('serviceId', $dto->serviceId);
        }
        if ($dto->from) {
            $qb->andWhere('rea.createdAt >= :from')->setParameter('from', $dto->from);
        }
        if ($dto->to) {
            $qb->andWhere('rea.createdAt <= :to')->setParameter('to', $dto->to);
        }
        if ($dto->priceFrom) {
            $qb->andWhere('JSONB_NUMERIC(rea.price, :key) >= :priceFrom')
                ->setParameter('key', $dto->currency)
                ->setParameter('priceFrom', $dto->priceFrom);
        }
        if ($dto->priceTo) {
            $qb->andWhere('JSONB_NUMERIC(rea.price, :key) <= :priceTo')
                ->setParameter('key', $dto->currency)
                ->setParameter('priceTo', $dto->priceTo);
        }
        if ($dto->status) {
            $qb->andWhere('rea.status = :status')->setParameter('status', $dto->status);
        }
        if ($dto->regions) {
            $qb->andWhere("JSONB_TEXT(rea.address, 'region') IN (:regions)")
                ->setParameter('regions', $dto->regions);
        }
        if ($dto->districts) {
            $qb->andWhere("JSONB_TEXT(rea.address, 'district') IN (:districts)")
                ->setParameter('districts', $dto->districts);
        }
        if ($dto->infrastructures) {
            $qb->andWhere("JSONB_OR(rea.infrastructures, :infrastructures) = true")
                ->setParameter('infrastructures', json_encode($dto->infrastructures, JSON_UNESCAPED_UNICODE));
        }
        if ($dto->order) {
            $qb->orderBy('rea.id', $dto->order);
        }
        if ($dto->priceOrder) {
            $qb->orderBy('rea.price', $dto->priceOrder);
        }

        return $qb;
    }
}
