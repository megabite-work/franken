<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\Announcement\AnnouncementQueryDto;
use App\Entity\Announcement;
use App\Entity\CurrencyRate;
use App\Entity\UserFavorite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Announcement>
 */
class AnnouncementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Announcement::class);
    }

    public function findAllByQuery(AnnouncementQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('a')
            ->select('a', 'c', 's', 'u', 'o')
            ->join('a.category', 'c')
            ->join('a.service', 's')
            ->join('a.user', 'u')
            ->leftJoin('a.operator', 'o');
        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findAllRealEstateAnnouncementsByQuery(AnnouncementQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('a')
            ->select('a', 'c', 's', 'u', 'o', 'f')
            ->join('a.category', 'c')
            ->join('a.service', 's')
            ->join('a.user', 'u')
            ->leftJoin('a.operator', 'o')
            ->leftJoin('a.favorites', 'f')
            ->where('a INSTANCE OF App\Entity\RealEstateAnnouncement');
        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function countByFilter(AnnouncementQueryDto $dto): int
    {
        $qb = $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->join('a.category', 'c')
            ->join('a.service', 's')
            ->join('a.user', 'u')
            ->leftJoin('a.operator', 'o');

        if ($dto->type && $dto->type === Announcement::TYPE_ESTATE) {
            $qb->andWhere('a INSTANCE OF App\Entity\RealEstateAnnouncement');
        } else if ($dto->type && $dto->type === Announcement::TYPE_CAR) {
            $qb->andWhere('a INSTANCE OF App\Entity\UserCarAnnouncement');
        }

        return $this->filter($qb, $dto)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findById(int $id): ?Announcement
    {
        $dql = 'SELECT a, c, s, u, o, f, ac
            FROM App\Entity\Announcement a
            JOIN a.category c
            JOIN a.service s
            JOIN a.user u
            LEFT JOIN a.operator o
            LEFT JOIN a.favorites f
            LEFT JOIN a.announcementAccesses ac
            WHERE a.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findByIdWithAccesses(int $id): ?Announcement
    {
        $dql = 'SELECT a, ac
            FROM App\Entity\Announcement a
            LEFT JOIN a.announcementAccesses ac
            WHERE a.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findByIds(array $ids): array
    {
        $dql = 'SELECT a
            FROM App\Entity\Announcement a
            WHERE a.id IN (:ids)';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('ids', $ids)
            ->getResult();
    }

    public function getCountByServiceId(int $serviceId): int
    {
        $dql = 'SELECT COUNT(a.id)
            FROM App\Entity\Announcement a
            JOIN a.service s
            WHERE s.id = :serviceId';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('serviceId', $serviceId)
            ->getSingleScalarResult();
    }

    private function filter(QueryBuilder $qb, AnnouncementQueryDto $dto): QueryBuilder
    {
        if ($dto->type && $dto->type === Announcement::TYPE_ESTATE) {
            $qb->andWhere('a INSTANCE OF App\Entity\RealEstateAnnouncement');
        } else if ($dto->type && $dto->type === Announcement::TYPE_CAR) {
            $qb->andWhere('a INSTANCE OF App\Entity\UserCarAnnouncement');
        }
        if ($dto->userId) {
            $qb->andWhere('u.id = :userId')
                ->setParameter('userId', $dto->userId);
        }
        if ($dto->categoryIds) {
            $qb->andWhere('c.id IN (:categoryIds)')
                ->setParameter('categoryIds', $dto->categoryIds);
        }
        if ($dto->serviceId) {
            $qb->andWhere('s.id = :serviceId')
                ->setParameter('serviceId', $dto->serviceId);
        }
        if ($dto->from) {
            $qb->andWhere('a.createdAt >= :from')->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('a.createdAt <= :to')->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }
        if ($dto->priceFrom) {
            $qb->andWhere('JSONB_NUMERIC(a.price, :key) >= :priceFrom')
                ->setParameter('key', $dto->currency)
                ->setParameter('priceFrom', $dto->priceFrom);
        }
        if ($dto->priceTo) {
            $qb->andWhere('JSONB_NUMERIC(a.price, :key) <= :priceTo')
                ->setParameter('key', $dto->currency)
                ->setParameter('priceTo', $dto->priceTo);
        }
        if ($dto->status) {
            $qb->andWhere('a.status = :status')->setParameter('status', $dto->status);
        }
        if ($dto->regions) {
            $qb->andWhere("JSONB_TEXT(a.address, 'region') IN (:regions)")
                ->setParameter('regions', $dto->regions);
        }
        if ($dto->districts) {
            $qb->andWhere("JSONB_TEXT(a.address, 'district') IN (:districts)")
                ->setParameter('districts', $dto->districts);
        }
        if ($dto->longitude && $dto->latitude && $dto->radius) {
            $qb->andWhere('ST_DWithin(a.location, :longitude, :latitude, :radius) = true')
                ->setParameter('longitude', $dto->longitude)
                ->setParameter('latitude', $dto->latitude)
                ->setParameter('radius', $dto->radius);
        }
        if ($dto->infrastructures) {
            $qb->andWhere("JSONB_OR(a.infrastructures, :infrastructures) = true")
                ->setParameter('infrastructures', json_encode($dto->infrastructures, JSON_UNESCAPED_UNICODE));
        }
        if ($dto->order) {
            $qb->orderBy('a.id', $dto->order);
        }
        if ($dto->priceOrder) {
            $qb->orderBy('a.price', $dto->priceOrder);
        }
        if ($dto->sort) {
            $qb = match ($dto->sort) {
                'latest' => $qb->orderBy('a.createdAt', 'DESC'),
                'cheaper_than_avg' => $qb
                    ->andWhere("JSONB_FLOAT(a.price, :currency) < (SELECT AVG(JSONB_FLOAT(a2.price, :currency)) FROM App\Entity\Announcement a2)")
                    ->setParameter('currency', $dto->currency ?? CurrencyRate::UZS),
                'expensive_than_avg' => $qb
                    ->andWhere("JSONB_FLOAT(a.price, :currency) > (SELECT AVG(JSONB_FLOAT(a2.price, :currency)) FROM App\Entity\Announcement a2)")
                    ->setParameter('currency', $dto->currency ?? CurrencyRate::UZS),
                'price_asc' => $qb->orderBy("JSONB_FLOAT(a.price, :currency)", 'ASC')
                    ->setParameter('currency', $dto->currency ?? CurrencyRate::UZS),
                'price_desc' => $qb->orderBy("JSONB_FLOAT(a.price, :currency)", 'DESC')
                    ->setParameter('currency', $dto->currency ?? CurrencyRate::UZS),
            };
        }
        if ($dto->roomCount) {
            $qb->andWhere('a.roomCount = :roomCount')
                ->setParameter('roomCount', $dto->roomCount);
        }
        if ($dto->floorCount) {
            $qb->andWhere('a.floorCount = :floorCount')
                ->setParameter('floorCount', $dto->floorCount);
        }
        if ($dto->floor) {
            $qb->andWhere('a.floor = :floor')
                ->setParameter('floor', $dto->floor);
        }
        if ($dto->homeDetails) {
            $qb->andWhere("JSONB_OR(a.homeDetails, :homeDetails) = true")
                ->setParameter('homeDetails', json_encode($dto->homeDetails, JSON_UNESCAPED_UNICODE));
        }
        if ($dto->buildingMaterials) {
            $qb->andWhere("JSONB_OR(a.buildingMaterials, :buildingMaterials) = true")
                ->setParameter('buildingMaterials', json_encode($dto->buildingMaterials, JSON_UNESCAPED_UNICODE));
        }
        if ($dto->priceOptions) {
            $qb->andWhere("JSONB_OR(a.priceOptions, :priceOptions) = true")
                ->setParameter('priceOptions', json_encode($dto->priceOptions, JSON_UNESCAPED_UNICODE));
        }

        return $qb;
    }

    public function getRecentAnnouncementCountByUserFavorite(UserFavorite $userFavorite): int
    {
        $qb = $this->createQueryBuilder('rea')
            ->select('COUNT(a.id)')
            ->join('a.category', 'c')
            ->join('a.service', 's')
            ->join('a.user', 'u')
            ->leftJoin('a.operator', 'o')
            ->where('a.createdAt >= :createdAt')
            ->setParameter('createdAt', $userFavorite->getUpdatedAt());
        $dto = AnnouncementQueryDto::fromArray($userFavorite->getFilter());

        return (int) $this->filter($qb, $dto)->getQuery()->getSingleScalarResult();
    }

    public function findAllIndexedById(array $ids = []): array
    {
        return $this->createQueryBuilder('a')
            ->indexBy('a', 'a.id')
            ->where('a.id IN (:ids)')
            ->setParameter('ids', $ids)
            ->getQuery()
            ->getResult();
    }

    public function markExpired()
    {
        $yesterdayStart = (new \DateTimeImmutable('yesterday'))->setTime(0, 0, 0);
        $todayStart = (new \DateTimeImmutable('today'))->setTime(0, 0, 0);

        $this->getEntityManager()->createQueryBuilder()
            ->update('App\Entity\Announcement', 'a')
            ->set('a.status', ':status')
            ->where('a.expiredAt >= :yesterdayStart')
            ->andWhere('a.expiredAt < :todayStart')
            ->setParameter('yesterdayStart', $yesterdayStart)
            ->setParameter('todayStart', $todayStart)
            ->setParameter('status', Announcement::STATUS_EXPIRED)
            ->getQuery()
            ->execute();
    }
}
