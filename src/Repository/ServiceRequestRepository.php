<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\ServiceRequest\ServiceRequestQueryDto;
use App\Dto\Staff\ModerationsQueryDto;
use App\Entity\ServiceRequest;
use App\Entity\ServiceRequestItem;
use App\Enum\AnnouncementType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ServiceRequest>
 */
class ServiceRequestRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ServiceRequest::class);
    }

    public function findAllByQuery(ServiceRequestQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('sr')
            ->select('sr, s, u, m, i, p')
            ->leftJoin('sr.items', 'i')
            ->leftJoin('i.service', 's')
            ->leftJoin('i.partner', 'p')
            ->leftJoin('sr.user', 'u')
            ->leftJoin('sr.moderator', 'm');

        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function getSummary(ServiceRequestQueryDto $dto)
    {
        $sql = "SELECT 
                COUNT(DISTINCT sr.id) as count,
                COUNT(sri.id) as total,
                COUNT(CASE WHEN sri.status = ? THEN 1 END) as processed,
                COUNT(CASE WHEN sri.status = ? THEN 1 END) as completed,
                COUNT(CASE WHEN sri.status = ? THEN 1 END) as pending,
                COUNT(CASE WHEN sri.status = ? THEN 1 END) as cancelled
            FROM service_request_item sri
            JOIN service_request sr ON sri.service_request_id = sr.id";

        $params = [
            ServiceRequestItem::STATUS_IN_PROGRESS,
            ServiceRequestItem::STATUS_COMPLETED,
            ServiceRequestItem::STATUS_PENDING,
            ServiceRequestItem::STATUS_CANCELLED
        ];

        if ($dto->userId) {
            $sql .= " WHERE sr.user_id = ?";
            $params[] = $dto->userId;
        }

        return $this->getEntityManager()
            ->getConnection()
            ->executeQuery($sql, $params)
            ->fetchAssociative();
    }

    public function findById(int $id): ?ServiceRequest
    {
        $dql = 'SELECT sr, s, p, u, m, i
            FROM App\Entity\ServiceRequest sr
            LEFT JOIN sr.items i
            LEFT JOIN i.service s
            LEFT JOIN i.partner p
            LEFT JOIN sr.user u
            LEFT JOIN sr.moderator m
            WHERE s.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findAllByModerator(int $id, ModerationsQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('sr')
            ->select('sr, s, u, m, i')
            ->leftJoin('sr.items', 'i')
            ->leftJoin('i.service', 's')
            ->leftJoin('sr.user', 'u')
            ->leftJoin('sr.moderator', 'm')
            ->where('m.id = :id')
            ->setParameter('id', $id);
        $qb = $this->moderationsFilter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findAllModerationsByModerator(int $id, ModerationsQueryDto $dto): Paginator
    {
        return $this->findAllByModerator($id, $dto);
    }

    private function moderationsFilter(QueryBuilder $qb, ModerationsQueryDto $dto): QueryBuilder
    {
        if ($dto->status) {
            $qb->andWhere('i.status = :status')
                ->setParameter('status', $dto->status);
        }
        if ($dto->from) {
            $qb->andWhere('mh.createdAt >= :from ')->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('mh.createdAt <= :to')->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }
        if ($dto->slug) {
            $qb->andWhere('LOWER(sr.slug) LIKE :slug')->setParameter('slug', '%' . mb_strtolower($dto->slug) . '%');
        }

        return $qb;
    }

    private function filter(QueryBuilder $qb, ServiceRequestQueryDto $dto): QueryBuilder
    {
        if ($dto->userId) {
            $qb->andWhere('u.id = :userId')
                ->setParameter('userId', $dto->userId);
        }
        if ($dto->status) {
            $qb->andWhere('i.status = :status')
                ->setParameter('status', $dto->status);
        }
        if ($dto->serviceType) {
            $qb->andWhere('s.type = :serviceType')
                ->setParameter('serviceType', $dto->serviceType);
        }
        if ($dto->announcementType) {
            $qb->andWhere('s.announcementType = :announcementType')
                ->setParameter('announcementType', AnnouncementType::from($dto->announcementType));
        }
        if ($dto->from) {
            $qb->andWhere('sr.createdAt >= :from')->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('sr.createdAt <= :to')->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }

        $qb->orderBy('sr.createdAt', $dto->sort ?? 'DESC');

        return $qb;
    }
}
