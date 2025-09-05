<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\Staff\StaffQueryDto;
use App\Entity\AbstractUser;
use App\Entity\Staff;
use App\Enum\ModeratorType;
use App\Enum\UserRole;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Security\User\UserLoaderInterface;

/**
 * @extends ServiceEntityRepository<Staff>
 */
class StaffRepository extends ServiceEntityRepository implements UserLoaderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Staff::class);
    }

    public function loadUserByIdentifier(string $identifier): ?AbstractUser
    {
        return $this
            ->getEntityManager()
            ->createQuery(
                'SELECT s
                FROM App\Entity\Staff s
                WHERE s.login = :identifier'
            )
            ->setParameter('identifier', $identifier)
            ->getOneOrNullResult();
    }

    public function findAllByQuery(StaffQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('s')
            ->select('s, mh, sr, sri')
            ->leftJoin('s.moderationHistories', 'mh')
            ->leftJoin('s.serviceRequests', 'sr')
            ->leftJoin('sr.items', 'sri')
            ->andWhere('JSONB_CONTAINS(s.types, :moderatorType) = true')
            ->setParameter('moderatorType', json_encode([$dto->moderatorType], JSON_UNESCAPED_UNICODE))
            ->orderBy('s.id', $dto->sort);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findById(int $id): ?Staff
    {
        $dql = 'SELECT s
            FROM App\Entity\Staff s
            WHERE s.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findByType(ModeratorType $type): ?array
    {
        $dql = 'SELECT s
            FROM App\Entity\Staff s
            WHERE JSONB_CONTAINS(s.types, :type) = true AND s.role = :role';

        return $this
            ->getEntityManager()
            ->createQuery($dql)
            ->setParameter('type', json_encode($type, JSON_UNESCAPED_UNICODE))
            ->setParameter('role', UserRole::MODERATOR)
            ->getResult();
    }
}
