<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\Service\ServiceQueryDto;
use App\Entity\Service;
use App\Enum\AnnouncementType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Service>
 */
class ServiceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Service::class);
    }

    public function findAllByQuery(ServiceQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('s')
            ->select('s');
        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findById(int $id): ?Service
    {
        $dql = 'SELECT s
            FROM App\Entity\Service s
            WHERE s.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, ServiceQueryDto $dto): QueryBuilder
    {
        if ($dto->type) {
            $qb->andWhere('s.type = :type')
                ->setParameter('type', $dto->type);
        }
        if (null !== $dto->isActive) {
            $qb->andWhere('s.isActive = :isActive')
                ->setParameter('isActive', $dto->isActive);
        }
        if ($dto->announcementType) {
            $qb->andWhere('s.announcementType = :announcementType')
                ->setParameter('announcementType', AnnouncementType::from($dto->announcementType));
        }
        if ($dto->title) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->eq("JSONB_ILIKE(s.title, 'uz', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(s.title, 'ru', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(s.title, 'uzc', :title)", 'TRUE')
            ))->setParameter('title', "%{$dto->title}%");
        }

        return $qb;
    }
}
