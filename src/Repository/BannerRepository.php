<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\Banner\BannerQueryDto;
use App\Entity\Banner;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Banner>
 */
class BannerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Banner::class);
    }

    public function findAllByQuery(BannerQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('b')
            ->select('b');
        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    private function filter(QueryBuilder $qb, BannerQueryDto $dto): QueryBuilder
    {
        if (null !== $dto->isActive) {
            $qb->andWhere('s.isActive = :isActive')
                ->setParameter('isActive', $dto->isActive);
        }
        if ($dto->title) {
            $qb->andWhere('LOWER(b.title) LIKE LOWER(:title)')
                ->setParameter('title', "%{$dto->title}%");
        }

        return $qb;
    }
}
