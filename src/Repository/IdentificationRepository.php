<?php

namespace App\Repository;

use App\Entity\Identification;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Identification>
 */
class IdentificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Identification::class);
    }

    public function findOneNotExpiredByRequestId(string $requestId): ?Identification
    {
        $identification = $this->findOneByChallenge($requestId);
        if (!$identification) {
            return null;
        }

        if ($identification->getAuthorizationCode()) {
            return null;
        }

        if ($identification->isExpired()) {
            return null;
        }

        return $identification;
    }

    public function findOneByChallenge(string $requestId): ?Identification
    {
        return $this->findOneBy(['requestId' => $requestId]);
    }

    public function findRandom(): ?Identification
    {
        return $this->createQueryBuilder('i')
            ->where('i.createdAt = :createdAt')
            ->setParameter('createdAt', new \DateTime("2025-01-01 00:00:00"))
            ->andWhere('i.updatedAt = :updatedAt')
            ->setParameter('updatedAt', new \DateTime("2025-01-01 00:00:00"))
            ->orderBy('RAND()')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
