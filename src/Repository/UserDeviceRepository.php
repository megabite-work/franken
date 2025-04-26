<?php

declare(strict_types=1);

namespace App\Repository;

use App\Dto\UserDevice\UserDeviceQueryDto;
use App\Entity\User;
use App\Entity\UserDevice;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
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
        $qb = $this->createQueryBuilder('d');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    private function filter(QueryBuilder $qb, UserDeviceQueryDto $dto): QueryBuilder
    {
        if ($dto->deviceType) {
            $qb->andWhere('d.deviceType = :deviceType')
                ->setParameter('deviceType', $dto->deviceType);
        }
        if ($dto->deviceToken) {
            $qb->andWhere('d.deviceToken = :deviceToken')
                ->setParameter('deviceToken', $dto->deviceToken);
        }
        if ($dto->userId) {
            $user = $this->getEntityManager()->getReference(User::class, $dto->userId);
            $qb->andWhere('d.user = :user')
                ->setParameter('user', $user);
        }

        return $qb;
    }
}
