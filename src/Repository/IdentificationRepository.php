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
}
