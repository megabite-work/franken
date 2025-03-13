<?php

namespace App\Repository;

use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Entity\UserCarAnnouncement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserCarAnnouncement>
 */
class UserCarAnnouncementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserCarAnnouncement::class);
    }

    public function findAllByQuery(UserCarAnnouncementQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('uca')
            ->select('uca', 'c', 's', 'u', 'o')
            ->join('uca.category', 'c')
            ->join('uca.service', 's')
            ->join('uca.user', 'u')
            ->leftJoin('uca.operator', 'o');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function findById(int $id): ?UserCarAnnouncement
    {
        $dql = 'SELECT uca, c, s, u, o
            FROM App\Entity\UserCarAnnouncement uca
            JOIN uca.category c
            JOIN uca.service s
            JOIN uca.user u
            LEFT JOIN uca.operator o
            WHERE uca.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, UserCarAnnouncementQueryDto $dto): QueryBuilder
    {
        if ($dto->categoryId) {
            $category = $this->getEntityManager()->getReference('App\Entity\Category', $dto->categoryId);
            $qb->andWhere('uca.category = :category')
                ->setParameter('category', $category);
        }
        if ($dto->serviceId) {
            $service = $this->getEntityManager()->getReference('App\Entity\Service', $dto->serviceId);
            $qb->andWhere('uca.service = :service')
                ->setParameter('service', $service);
        }

        return $qb;
    }
}
