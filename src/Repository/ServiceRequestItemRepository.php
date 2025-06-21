<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\Partner\PartnerServiceRequestItemQueryDto;
use App\Entity\ServiceRequestItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ServiceRequestItem>
 */
class ServiceRequestItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ServiceRequestItem::class);
    }

    public function findById(int $id): ?ServiceRequestItem
    {
        $dql = 'SELECT sri, sr, s, p, u, m
            FROM App\Entity\ServiceRequestItem sri
            LEFT JOIN sri.serviceRequest sr
            LEFT JOIN sri.service s
            LEFT JOIN sri.partner p
            LEFT JOIN sr.user u
            LEFT JOIN sr.moderator m
            WHERE s.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findAllPartnerServiceRequestItemsByQuery(int $partnerId, PartnerServiceRequestItemQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('sri')
            ->select('sri, sr, s, p, u, m')
            ->leftJoin('sri.serviceRequest', 'sr')
            ->leftJoin('sri.service', 's')
            ->leftJoin('sri.partner', 'p')
            ->leftJoin('sr.user', 'u')
            ->leftJoin('sr.moderator', 'm')
            ->where('p.id = :partnerId')
            ->setParameter('partnerId', $partnerId);

        $qb = $this->partnerFilter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }
    
    private function partnerFilter(QueryBuilder $qb, PartnerServiceRequestItemQueryDto $dto): QueryBuilder
    {
        if ($dto->from) {
            $qb->andWhere('sri.createdAt >= :from')->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('sri.createdAt <= :to')->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }

        $qb->orderBy('sri.createdAt', $dto->sort ?? 'DESC');

        return $qb;
    }
}
