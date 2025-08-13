<?php

namespace App\Repository;

use App\Dto\Location\LocationQueryDto;
use App\Entity\Location;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

class LocationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Location::class);
    }

    public function findAllByQuery(LocationQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('l')
            ->select('l')
            ->leftJoin('l.parent', 'p')
            ->leftJoin('l.children', 'ch')
            ->orderBy('l.id', 'ASC');

        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function findAllByQueryWithDistricts(LocationQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('l')
            ->select('l, ch')
            ->leftJoin('l.parent', 'p')
            ->leftJoin('l.children', 'ch')
            ->orderBy('l.id', 'ASC');

        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    public function findDistrictByCodeWithParent(int $code): ?Location
    {
        return $this->getEntityManager()
            ->createQuery(
                'SELECT l, p
                FROM App\Entity\Location l 
                JOIN l.parent p
                WHERE l.code = :code'
            )
            ->setParameter('code', $code)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, LocationQueryDto $dto): QueryBuilder
    {
        if ($dto->parentId) {
            $parent = $this->getEntityManager()->getReference(Location::class, $dto->parentId);
            $qb->andWhere('l.parent = :parent')
                ->setParameter('parent', $parent);
        } else {
            $qb->andWhere('l.parent IS NULL');
        }

        if (null !== $dto->isActive) {
            $qb->andWhere('l.isActive = :isActive')
                ->setParameter('isActive', $dto->isActive);
        }

        if ($dto->code) {
            $qb->andWhere('l.code = :code')
                ->setParameter('code', $dto->code);
        }

        if ($dto->title) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->eq("JSONB_ILIKE(l.title, 'uz', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(l.title, 'ru', :title)", 'TRUE'),
                $qb->expr()->eq("JSONB_ILIKE(l.title, 'uzc', :title)", 'TRUE')
            ))->setParameter('title', "%{$dto->title}%");
        }

        return $qb;
    }
}
