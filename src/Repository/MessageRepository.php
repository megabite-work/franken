<?php

namespace App\Repository;

use App\Dto\Message\MessageQueryDto;
use App\Entity\Message;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Message>
 */
class MessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Message::class);
    }

    public function findAllByQuery(MessageQueryDto $dto): array
    {
        $qb = $this->createQueryBuilder('m')
            ->select('m');
        $qb = $this->filter($qb, $dto);

        return $qb->getQuery()->getResult();
    }

    private function filter(QueryBuilder $qb, MessageQueryDto $dto): QueryBuilder
    {
        if ($dto->title) {
            $qb->andWhere('LOWER(m.title) LIKE LOWER(:title)')
                ->setParameter('title', "%{$dto->title}%");
        }

        return $qb;
    }
}
