<?php

namespace App\Repository;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Entity\RealEstateAnnouncement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\ParameterType;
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
        if ($dto->order) {
            $qb->orderBy('rea.id', $dto->order);
        }
        if ($dto->priceOrder) {
            $qb->orderBy('rea.price', $dto->priceOrder);
        }
        if ($dto->from) {
            $qb->andWhere('rea.createdAt >= :from')->setParameter('from', $dto->from);
        }
        if ($dto->to) {
            $qb->andWhere('rea.createdAt <= :to')->setParameter('to', $dto->to);
        }
        if ($dto->status) {
            $qb->andWhere('rea.status = :status')->setParameter('status', $dto->status);
        }
        if ($dto->region) {
            $qb->andWhere("JSONB_ILIKE(rea.address, 'region', :region) = true")
                ->setParameter('region', "%{$dto->region}%");
        }
        if ($dto->district) {
            $qb->andWhere("JSONB_ILIKE(rea.address, 'district', :district) = true")
                ->setParameter('district', "%{$dto->district}%");
        }
        if ($dto->infrastructures) {
            $qb->andWhere("JSONB_OR(rea.infrastructures, :infrastructures) = true")
                ->setParameter('title', json_encode($dto->infrastructures, JSON_UNESCAPED_UNICODE));
        }

        return $qb;
    }
}
