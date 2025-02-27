<?php

declare(strict_types=1);

namespace App\Repository;

use App\Dto\UserDevice\UserDeviceQueryDto;
use App\Entity\User;
use App\Entity\UserDevice;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class UserDeviceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserDevice::class);
    }

    public function findActiveDevicesByUser(User $user)
    {
        return $this->createQueryBuilder('d')
            ->andWhere('d.user = :user')
            ->setParameter('userId', $user)
            ->getQuery()
            ->getResult();
    }

    public function findByQueryDto(UserDeviceQueryDto $dto)
    {
        $query = $this->createQueryBuilder('d');

        if ($dto->deviceType) {
            $query->andWhere('d.deviceType = :deviceType')
                ->setParameter('deviceType', $dto->deviceType);
        }
        if ($dto->userId) {
            $user = $this->getEntityManager()->getReference(User::class, $dto->userId);
            $query->andWhere('d.user = :user')
                ->setParameter('user', $user);
        }

        return $query->getQuery()->getResult();
    }
}
