<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\Staff\ModerationsQueryDto;
use App\Dto\Staff\StaffQueryDto;
use App\Entity\Staff;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Security\User\UserLoaderInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @extends ServiceEntityRepository<Staff>
 */
class StaffRepository extends ServiceEntityRepository implements UserLoaderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Staff::class);
    }

    public function loadUserByIdentifier(string $identifier): ?UserInterface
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
            ->leftJoin('s.serviceRequest', 'sr')
            ->leftJoin('sr.items', 'sri')
            ->where('JSONB_CONTAINS(s.types, :moderatorType)')
            ->setParameter('moderatorType', json_encode([$dto->moderatorType], JSON_UNESCAPED_UNICODE))
            ->orderBy('s.createdAt', $dto->sort ?? 'DESC');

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

    public function findAllModerationsById(int $id, ModerationsQueryDto $dto): ?Staff
    {
        $qb = $this->createQueryBuilder('s')
            ->select('s, mh, a, sr, sri')
            ->leftJoin('s.moderationHistories', 'mh')
            ->leftJoin('mh.announcement', 'a')
            ->leftJoin('s.serviceRequest', 'sr')
            ->leftJoin('sr.items', 'sri')
            ->where('s.id = :id')
            ->setParameter('id', $id);

        return $this->filter($qb, $dto)->getQuery()->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, ModerationsQueryDto $dto): QueryBuilder
    {
        if ($dto->status) {
            $qb->andWhere('a.status = :status OR sri.status = :status')
                ->setParameter('status', $dto->status);
        }
        if ($dto->from) {
            $qb->andWhere('mh.createdAt >= :from OR sr.createdAt >= :from')->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('mh.createdAt <= :to OR sr.createdAt <= :to')->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }

        return $qb;
    }
}
