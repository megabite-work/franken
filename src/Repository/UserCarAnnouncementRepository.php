<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Entity\CurrencyRate;
use App\Entity\UserCarAnnouncement;
use App\Entity\UserFavorite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserCarAnnouncement>
 */
class UserCarAnnouncementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserCarAnnouncement::class);
    }

    public function findAllByQuery(UserCarAnnouncementQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('uca')
            ->select('uca', 'c', 's', 'u', 'o')
            ->join('uca.category', 'c')
            ->join('uca.service', 's')
            ->join('uca.user', 'u')
            ->leftJoin('uca.operator', 'o');
        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function countByFilter(UserCarAnnouncementQueryDto $dto): int
    {
        $qb = $this->createQueryBuilder('uca')
            ->select('COUNT(uca.id)')
            ->join('uca.category', 'c')
            ->join('uca.service', 's')
            ->join('uca.user', 'u')
            ->leftJoin('uca.operator', 'o');

        return $this->filter($qb, $dto)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findById(int $id): ?UserCarAnnouncement
    {
        $dql = 'SELECT uca, c, s, u, o
            FROM App\Entity\UserCarAnnouncement uca
            JOIN uca.category c
            JOIN uca.service s
            JOIN uca.user u
            LEFT JOIN uca.operator o
            WHERE uca.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function getCountByServiceId(int $serviceId): int
    {
        $dql = 'SELECT COUNT(uca.id)
            FROM App\Entity\UserCarAnnouncement uca
            JOIN uca.service s
            WHERE s.id = :serviceId';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('serviceId', $serviceId)
            ->getSingleScalarResult();
    }

    private function filter(QueryBuilder $qb, UserCarAnnouncementQueryDto $dto): QueryBuilder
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
            $qb->andWhere('uca.createdAt >= :from')->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('uca.createdAt <= :to')->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }
        if ($dto->priceFrom) {
            $qb->andWhere('JSONB_NUMERIC(uca.price, :key) >= :priceFrom')
                ->setParameter('key', $dto->currency)
                ->setParameter('priceFrom', $dto->priceFrom);
        }
        if ($dto->priceTo) {
            $qb->andWhere('JSONB_NUMERIC(uca.price, :key) <= :priceTo')
                ->setParameter('key', $dto->currency)
                ->setParameter('priceTo', $dto->priceTo);
        }
        if ($dto->status) {
            $qb->andWhere('uca.status = :status')->setParameter('status', $dto->status);
        }
        if ($dto->regions) {
            $qb->andWhere("JSONB_TEXT(uca.address, 'region') IN (:regions)")
                ->setParameter('regions', $dto->regions);
        }
        if ($dto->districts) {
            $qb->andWhere("JSONB_TEXT(uca.address, 'district') IN (:districts)")
                ->setParameter('districts', $dto->districts);
        }
        if ($dto->longitude && $dto->latitude && $dto->radius) {
            $qb->andWhere('ST_DWithin(uca.location, :longitude, :latitude, :radius) = true')
                ->setParameter('longitude', $dto->longitude)
                ->setParameter('latitude', $dto->latitude)
                ->setParameter('radius', $dto->radius);
        }
        if ($dto->order) {
            $qb->orderBy('uca.id', $dto->order);
        }
        if ($dto->priceOrder) {
            $qb->orderBy('uca.price', $dto->priceOrder);
        }
        if ($dto->sort) {
            $qb = match ($dto->sort) {
                'latest' => $qb->orderBy('uca.createdAt', 'DESC'),
                'cheaper_than_avg' => $qb
                    ->andWhere("JSONB_FLOAT(uca.price, :currency) < (SELECT AVG(JSONB_FLOAT(uca2.price, :currency)) FROM App\Entity\RealEstateAnnouncement uca2)")
                    ->setParameter('currency', $dto->currency ?? CurrencyRate::UZS),
                'expensive_than_avg' => $qb
                    ->andWhere("JSONB_FLOAT(uca.price, :currency) > (SELECT AVG(JSONB_FLOAT(uca2.price, :currency)) FROM App\Entity\UserCarAnnouncement uca2)")
                    ->setParameter('currency', $dto->currency ?? CurrencyRate::UZS),
                'price_asc' => $qb
                    ->orderBy("JSONB_FLOAT(uca.price, :currency)", 'ASC')
                    ->setParameter('currency', $dto->currency ?? CurrencyRate::UZS),
                'price_desc' => $qb
                    ->orderBy("JSONB_FLOAT(uca.price, :currency)", 'DESC')
                    ->setParameter('currency', $dto->currency ?? CurrencyRate::UZS),
            };
        }

        return $qb;
    }

    public function getRecentAnnouncementCountByUserFavorite(UserFavorite $userFavorite): int
    {
        $qb = $this->createQueryBuilder('uca')
            ->select('COUNT(uca.id)')
            ->join('uca.category', 'c')
            ->join('uca.service', 's')
            ->join('uca.user', 'u')
            ->leftJoin('uca.operator', 'o')
            ->where('uca.createdAt >= :createdAt')
            ->setParameter('createdAt', $userFavorite->getUpdatedAt());
        $dto = UserCarAnnouncementQueryDto::fromArray($userFavorite->getFilter());

        return (int) $this->filter($qb, $dto)->getQuery()->getSingleScalarResult();
    }

    public function findAllIndexedById(array $ids = []): array
    {
        return $this->createQueryBuilder('uca')
            ->indexBy('uca', 'uca.id')
            ->where('uca.id IN (:ids)')
            ->setParameter('ids', $ids)
            ->getQuery()
            ->getResult();
    }

    public function markExpired()
    {
        $this->getEntityManager()->createQueryBuilder()
            ->update('App\Entity\UserCarAnnouncement', 'uca')
            ->set('uca.expiredAt', ':expiredAt')
            ->where('uca.acceptedAt < :now')
            ->andWhere('uca.expiredAt IS NULL')
            ->setParameter('expiredAt', new \DateTimeImmutable())
            ->setParameter('now', new \DateTimeImmutable('-' . UserCarAnnouncement::DEFAULT_EXPIRED_DAYS . ' days'))
            ->getQuery()
            ->execute();
    }
}
