<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\DeviceToken;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DeviceToken>
 */
class DeviceTokenRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DeviceToken::class);
    }

    public function findByToken(array $criteria): array
    {
        return $this->findBy($criteria, null, 2);
    }

    public function existsByToken(string $token): bool
    {
        $result = $this->getEntityManager()->getConnection()->executeQuery(
            'SELECT 1 FROM device_token WHERE token = :token LIMIT 1',
            ['token' => $token]
        );

        return $result->rowCount() > 0;
    }
}
