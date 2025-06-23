<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\Partner\PartnerQueryDto;
use App\Entity\Partner;
use App\Enum\AnnouncementType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Security\User\UserLoaderInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @extends ServiceEntityRepository<Partner>
 */
class PartnerRepository extends ServiceEntityRepository implements UserLoaderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Partner::class);
    }

    public function loadUserByIdentifier(string $identifier): ?UserInterface
    {
        return $this
            ->getEntityManager()
            ->createQuery(
                'SELECT p
                FROM App\Entity\Partner p
                WHERE p.login = :identifier'
            )
            ->setParameter('identifier', $identifier)
            ->getOneOrNullResult();
    }

    public function findAllByQuery(PartnerQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('p')
            ->select('p, ps, s, sri, sr, c, m, sris')
            ->leftJoin('p.partnerServices', 'ps')
            ->leftJoin('ps.service', 's')
            ->leftJoin('p.serviceRequestItems', 'sri')
            ->leftJoin('sri.serviceRequest', 'sr')
            ->leftJoin('sr.user', 'c')
            ->leftJoin('sr.moderator', 'm')
            ->leftJoin('sri.service', 'sris');
        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findById(int $id): ?Partner
    {
        $dql = 'SELECT p, ps, s
            FROM App\Entity\Partner p
            LEFT JOIN p.partnerServices ps
            LEFT JOIN ps.service s
            WHERE p.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, PartnerQueryDto $dto): QueryBuilder
    {
        if ($dto->serviceType) {
            $qb->andWhere('s.announcementType = :announcementType')
                ->setParameter('announcementType', AnnouncementType::from($dto->serviceType));
        }
        if ($dto->from) {
            $qb->andWhere('p.createdAt >= :from')->setParameter('from', (new \DateTime($dto->from))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->to) {
            $qb->andWhere('p.createdAt <= :to')->setParameter('to', (new \DateTime($dto->to))->setTime(23, 59, 59)->format('Y-m-d H:i:s'));
        }

        $qb->orderBy('p.createdAt', $dto->sort ?? 'DESC');

        return $qb;
    }
}
