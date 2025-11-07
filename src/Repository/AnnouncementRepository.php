<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\Announcement\AnnouncementQueryDto;
use App\Dto\Staff\ModerationsQueryDto;
use App\Entity\Announcement;
use App\Entity\AnnouncementHistory;
use App\Entity\CurrencyRate;
use App\Entity\ModerationHistory;
use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use App\Entity\UserFavorite;
use App\Enum\AnnouncementType;
use App\Enum\DealType;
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
        $qb = $this->getEntityManager()->createQueryBuilder();

        if ($dto->type && $dto->type === AnnouncementType::CAR->value) {
            $qb->from(UserCarAnnouncement::class, 'a');
        } else {
            $qb->from(RealEstateAnnouncement::class, 'a');
        }

        $qb->select('a', 'c', 'u', 'f', 'ac', 'h', 't')
            ->join('a.category', 'c')
            ->join('a.user', 'u')
            ->leftJoin('a.favorites', 'f')
            ->leftJoin('a.announcementAccesses', 'ac')
            ->leftJoin('a.histories', 'h')
            ->leftJoin('a.transactions', 't');
        $qb = $this->filter($qb, $dto);

        if ($dto->order) {
            $qb->orderBy('a.id', $dto->order);
        }
        if ($dto->priceOrder) {
            $qb->addOrderBy('a.price', $dto->priceOrder);
        }
        if ($dto->sort) {
            $qb = match ($dto->sort) {
                'latest' => $qb->addOrderBy('a.createdAt', 'DESC'),
                'cheaper_than_avg' => $qb
                    ->andWhere("JSONB_FLOAT(a.price, :currency1) < (SELECT AVG(JSONB_FLOAT(a_sub2.price, :currency2)) FROM App\Entity\Announcement a_sub2)")
                    ->setParameter('currency1', $dto->currency ?? CurrencyRate::UZS)
                    ->setParameter('currency2', $dto->currency ?? CurrencyRate::UZS),
                'expensive_than_avg' => $qb
                    ->andWhere("JSONB_FLOAT(a.price, :currency3) > (SELECT AVG(JSONB_FLOAT(a_sub3.price, :currency4)) FROM App\Entity\Announcement a_sub3)")
                    ->setParameter('currency3', $dto->currency ?? CurrencyRate::UZS)
                    ->setParameter('currency4', $dto->currency ?? CurrencyRate::UZS),
                'price_asc' => $qb->addOrderBy('JSONB_FLOAT(a.price, :currency5)', 'ASC')
                    ->setParameter('currency5', $dto->currency ?? CurrencyRate::UZS),
                'price_desc' => $qb->addOrderBy('JSONB_FLOAT(a.price, :currency6)', 'DESC')
                    ->setParameter('currency6', $dto->currency ?? CurrencyRate::UZS),
                default => $qb,
            };
        }

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findAllByQueryForAdminDashboard(AnnouncementQueryDto $dto): Paginator
    {
        $qb = $this->getQueryForAdminDashboard($dto)

            /*           ->where('a.status != :status')
            ->setParameter('status', Announcement::STATUS_CREATED) */;

        $qb = $this->filter($qb, $dto);

        if ($dto->order) {
            $qb->orderBy('a.id', $dto->order);
        }

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function countByFilter(AnnouncementQueryDto $dto): int
    {
        $qb = $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->join('a.category', 'c')
            ->join('a.user', 'u');

        if ($dto->type && $dto->type === AnnouncementType::ESTATE->value) {
            $qb->andWhere('a INSTANCE OF App\Entity\RealEstateAnnouncement');
        } elseif ($dto->type && $dto->type === AnnouncementType::CAR->value) {
            $qb->andWhere('a INSTANCE OF App\Entity\UserCarAnnouncement');
        }

        return (int) $this->filter($qb, $dto)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findById(int $id): ?Announcement
    {
        $dql = 'SELECT a,c,u,f,ac,h,t,acdt,att
            FROM App\Entity\Announcement a
            JOIN a.category c
            LEFT JOIN c.attributeCategoryDealTypes acdt WITH acdt.dealType = a.dealType
            LEFT JOIN acdt.attribute att
            JOIN a.user u
            LEFT JOIN a.favorites f
            LEFT JOIN a.announcementAccesses ac
            LEFT JOIN a.histories h
            LEFT JOIN a.transactions t
            WHERE a.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findByIdWithHistoryAndModerations(int $id): ?Announcement
    {
        $dql = 'SELECT a,h,mh,u
            FROM App\Entity\Announcement a
            LEFT JOIN a.histories h
            LEFT JOIN a.moderationHistories mh
            JOIN a.user u
            WHERE a.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findByIdForSimilar(int $id): ?Announcement
    {
        $dql = 'SELECT a, c
            FROM App\Entity\Announcement a
            JOIN a.category c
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

    public function getCountByDealType(DealType $dealType, $discriminator): int
    {
        $dql = "SELECT COUNT(a.id)
            FROM App\Entity\Announcement a
            WHERE a.dealType = :dealType AND a INSTANCE OF $discriminator";

        return (int) $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('dealType', $dealType)
            ->getSingleScalarResult();
    }

    public function getRecentAnnouncementCountByUserFavorite(UserFavorite $userFavorite): int
    {
        $qb = $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->join('a.category', 'c')
            ->join('a.user', 'u')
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

        $this->getEntityManager()
            ->createQueryBuilder()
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

    public function findAllByModerator(int $id, ModerationsQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('a')
            ->select('a')
            ->leftJoin('a.moderationHistories', 'mh')
            ->leftJoin('mh.moderator', 'm')
            ->where('m.id = :id')
            ->setParameter('id', $id);
        $qb = $this->moderationsFilter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findAllModerationsByModerator(int $id, ModerationsQueryDto $dto): Paginator
    {
        $qb = $this
            ->getEntityManager()
            ->createQueryBuilder()
            ->from(ModerationHistory::class, 'mh')
            ->select('mh, a')
            ->leftJoin('mh.announcement', 'a')
            ->leftJoin('mh.moderator', 'm')
            ->where('m.id = :id')
            ->setParameter('id', $id)
            ->orderBy('mh.startedAt', 'DESC');

        if ($dto->from) {
            $qb->andWhere('mh.startedAt >= :from ')->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('mh.finishedAt <= :to')->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }
        if ($dto->slug) {
            $qb->andWhere('LOWER(a.slug) LIKE :slug')->setParameter('slug', '%' . mb_strtolower($dto->slug) . '%');
        }
        if ($dto->status) {
            $qb->andWhere('mh.status = :status')->setParameter('status', $dto->status);
        }

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findByModerator(int $id, int $moderatorId): ?Announcement
    {
        return $this->createQueryBuilder('a')
            ->select('a, mh , ah')
            ->leftJoin('a.moderationHistories', 'mh')
            ->leftJoin('a.histories', 'ah')
            ->leftJoin('mh.moderator', 'm')
            ->where('m.id = :mid')
            ->setParameter('mid', $moderatorId)
            ->andWhere('a.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function countByModerator(int $id): int
    {
        return (int) $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->leftJoin('a.moderationHistories', 'mh')
            ->leftJoin('mh.moderator', 'm')
            ->where('m.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countByStatus(string $status, AnnouncementQueryDto $dto): int
    {
        if ($status == Announcement::STATUS_DELETED && $this->getEntityManager()->getFilters()->isEnabled('softdeleteable')) {
            $this->getEntityManager()->getFilters()->disable('softdeleteable');
        }

        return (int) $this->getQueryForAdminDashboard($dto)
            ->select('COUNT(a.id)')
            ->andWhere('a.status = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function totalCount(AnnouncementQueryDto $dto): int
    {
        return (int) $this->getQueryForAdminDashboard($dto)
            ->select('COUNT(a.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function totalPriceSumByType(string $type, AnnouncementQueryDto $dto): float
    {
        if (! \in_array($type, [AnnouncementHistory::TYPE_POST, AnnouncementHistory::TYPE_TOP], true)) {
            return 0;
        }

        return (float) $this->getQueryForAdminDashboard($dto)
            ->select("SUM(JSONB_FLOAT(h.data, 'price')) AS total")
            ->andWhere("JSONB_HAS_KEY(h.data, :type) = true")
            ->andWhere('h.type = :htype')
            ->setParameter('htype', AnnouncementHistory::TYPE_STATUS)
            ->setParameter('type', $type)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function topCount(AnnouncementQueryDto $dto): int
    {
        return (int) $this->getQueryForAdminDashboard($dto)
            ->select('COUNT(h.id) as count')
            ->andWhere("JSONB_HAS_KEY(h.data, 'top') = true")
            ->andWhere("h.type = :htype")
            ->setParameter('htype', AnnouncementHistory::TYPE_STATUS)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findByUserId(int $userId)
    {
        return $this->createQueryBuilder('a')
            ->select('a')
            ->join('a.user', 'u')
            ->where('u.id = :userId')
            ->setParameter('userId', $userId)
            ->getQuery()
            ->getResult();
    }

    public function getAnnouncementAvgPrice()
    {
        $qb = $this->createQueryBuilder('a');

        $realEstateAvg = (clone $qb)
            ->select("SUM(JSONB_FLOAT(a.price, 'uzs'))/COUNT(a.id)")
            ->where('a INSTANCE OF App\Entity\RealEstateAnnouncement')
            ->getQuery()
            ->getSingleScalarResult();

        $userCarAvg = (clone $qb)
            ->select("SUM(JSONB_FLOAT(a.price, 'uzs'))/COUNT(a.id)")
            ->where('a INSTANCE OF App\Entity\UserCarAnnouncement')
            ->getQuery()
            ->getSingleScalarResult();

        return [
            'rea' => round($realEstateAvg) ?? 0,
            'uca' => round($userCarAvg) ?? 0
        ];
    }

    private function moderationsFilter(QueryBuilder $qb, ModerationsQueryDto $dto): QueryBuilder
    {
        if ($dto->status) {
            $qb->andWhere('a.status = :status')
                ->setParameter('status', $dto->status);
        }
        if ($dto->from) {
            $qb->andWhere('mh.createdAt >= :from ')->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('mh.createdAt <= :to')->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }

        return $qb;
    }

    private function filter(QueryBuilder $qb, AnnouncementQueryDto $dto): QueryBuilder
    {
        if ($dto->excludeIds) {
            $qb->andWhere('a.id NOT IN (:ids)')
                ->setParameter('ids', $dto->excludeIds);
        }
        if ($dto->userId) {
            $qb->andWhere('u.id = :userId')
                ->setParameter('userId', $dto->userId);
        }
        if ($dto->categoryIds) {
            $qb->andWhere('c.id IN (:categoryIds)')
                ->setParameter('categoryIds', $dto->categoryIds);
        }
        if ($dto->dealType) {
            $qb->andWhere('a.dealType = :dealType')
                ->setParameter('dealType', DealType::from($dto->dealType));
        }
        if ($dto->from) {
            $qb->andWhere('a.createdAt >= :from')
                ->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('a.createdAt <= :to')
                ->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }
        if ($dto->priceFrom) {
            $qb->andWhere('JSONB_NUMERIC(a.price, :key2) >= :priceFrom')
                ->setParameter('key2', $dto->currency)
                ->setParameter('priceFrom', $dto->priceFrom);
        }
        if ($dto->priceTo) {
            $qb->andWhere('JSONB_NUMERIC(a.price, :key1) <= :priceTo')
                ->setParameter('key1', $dto->currency)
                ->setParameter('priceTo', $dto->priceTo);
        }
        if ($dto->status) {
            $qb->andWhere('a.status = :status')
                ->setParameter('status', $dto->status);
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
        if ($dto->cheap) {
            $avg = $this->createQueryBuilder('avg_price_sub')
                ->select('AVG(JSONB_FLOAT(avg_price_sub.price, :currency8))')
                ->setParameter('currency8', $dto->currency ?? CurrencyRate::UZS)
                ->getQuery()
                ->getSingleScalarResult();
            $qb->andWhere("JSONB_FLOAT(a.price, :currency7) < :avg")
                ->setParameter('currency7', $dto->currency ?? CurrencyRate::UZS)
                ->setParameter('avg', $avg);
        }
        if ($dto->roomCount) {
            $qb
                ->andWhere('a.roomCount = :roomCount')
                ->setParameter('roomCount', $dto->roomCount);
        }
        if ($dto->floorCount) {
            $qb->andWhere('a.floorCount = :floorCount')
                ->setParameter('floorCount', $dto->floorCount);
        }
        if ($dto->floor) {
            $qb
                ->andWhere('a.floor = :floor')
                ->setParameter('floor', $dto->floor);
        }
        if ($dto->infrastructures) {
            $qb
                ->andWhere('JSONB_OR(a.infrastructures, :infrastructures) = true')
                ->setParameter('infrastructures', $dto->infrastructures, \Doctrine\DBAL\ArrayParameterType::STRING);
        }
        if ($dto->homeDetails) {
            $qb
                ->andWhere('JSONB_OR(a.homeDetails, :homeDetails) = true')
                ->setParameter('homeDetails', $dto->homeDetails, \Doctrine\DBAL\ArrayParameterType::STRING);
        }
        if ($dto->buildingMaterials) {
            $qb
                ->andWhere('JSONB_OR(a.buildingMaterials, :buildingMaterials) = true')
                ->setParameter('buildingMaterials', $dto->buildingMaterials, \Doctrine\DBAL\ArrayParameterType::STRING);
        }
        if ($dto->priceOptions) {
            $qb->andWhere('JSONB_OR(a.priceOptions, :priceOptions) = true')
                ->setParameter('priceOptions', $dto->priceOptions, \Doctrine\DBAL\ArrayParameterType::STRING);
        }

        return $qb;
    }

    private function getQueryForAdminDashboard(AnnouncementQueryDto $dto): QueryBuilder
    {
        $qb = $this->getEntityManager()->createQueryBuilder();

        if ($dto->type && $dto->type === AnnouncementType::ESTATE->value) {
            $qb->from(RealEstateAnnouncement::class, 'a');
        } elseif ($dto->type && $dto->type === AnnouncementType::CAR->value) {
            $qb->from(UserCarAnnouncement::class, 'a');
        } else {
            $qb->from(Announcement::class, 'a');
        }

        $qb->select('a', 'c', 'u', 'mh', 'h')
            ->join('a.category', 'c')
            ->join('a.user', 'u')
            ->leftJoin('a.moderationHistories', 'mh')
            ->leftJoin('a.histories', 'h', 'WITH', 'h.type = :htype')
            ->setParameter('htype', AnnouncementHistory::TYPE_STATUS);

        return $this->filter($qb, $dto);
    }
}
