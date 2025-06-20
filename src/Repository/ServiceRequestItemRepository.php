<?php

namespace App\Repository;

use App\Entity\ServiceRequestItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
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
}
