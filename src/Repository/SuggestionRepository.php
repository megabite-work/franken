<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\Suggestion\SuggestionQueryDto;
use App\Entity\Suggestion;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Suggestion>
 */
class SuggestionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Suggestion::class);
    }

    public function findAllByQuery(SuggestionQueryDto $dto, ?User $user = null): Paginator
    {
        $qb = $this->createQueryBuilder('sr')
            ->select('sr, s, u, m, i, p')
            ->leftJoin('sr.items', 'i')
            ->leftJoin('i.service', 's')
            ->leftJoin('i.partner', 'p')
            ->leftJoin('sr.user', 'u')
            ->leftJoin('sr.moderator', 'm');

        $qb = $this->filter($qb, $dto, $user);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findById(int $id): ?Suggestion
    {
        $dql = 'SELECT s, u
            FROM App\Entity\Suggestion s
            LEFT JOIN s.user u
            WHERE s.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, SuggestionQueryDto $dto, ?User $user = null): QueryBuilder
    {
        if ($dto->from) {
            $qb->andWhere('s.createdAt >= :from')->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('s.createdAt <= :to')->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }
        if ($user) {
            $qb->andWhere('s.user = :user')->setParameter('user', $user);
        }

        $qb->orderBy('s.createdAt', $dto->sort ?? 'DESC');

        return $qb;
    }
}
