<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\Partner\PartnerQueryDto;
use App\Dto\User\UserQueryDto;
use App\Entity\User;
use App\Enum\AnnouncementType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Security\User\UserLoaderInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements UserLoaderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function loadUserByIdentifier(string $identifier): ?UserInterface
    {
        return $this
            ->getEntityManager()
            ->createQuery(
                'SELECT u 
                FROM App\Entity\User u 
                WHERE u.username = :identifier OR u.phone = :identifier'
            )
            ->setParameter('identifier', $identifier)
            ->getOneOrNullResult();
    }

    public function findAllByQuery(UserQueryDto $dto): Paginator
    {
        $dql = 'SELECT u, i
                FROM App\Entity\User u
                LEFT JOIN u.identification i';
        $qb = $this->getEntityManager()->createQuery($dql);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findAllPartnersByQuery(PartnerQueryDto $dto): Paginator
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
        $qb = $this->partnerFilter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findPartnerById(int $id): ?User
    {
        $dql = 'SELECT p, ps, s
            FROM App\Entity\User p
            LEFT JOIN p.partnerServices ps
            LEFT JOIN ps.service s
            WHERE p.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findById(int $id)
    {
        $dql = 'SELECT u, i, rea, uca, re, uc
            FROM App\Entity\User u
            LEFT JOIN u.identification i
            LEFT JOIN u.realEstateAnnouncements rea
            LEFT JOIN u.userCarAnnouncements uca
            LEFT JOIN u.realEstates re
            LEFT JOIN u.userCars uc
            LEFT JOIN u.userTariffs uc
            WHERE u.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findMe(int $id)
    {
        $dql = 'SELECT u, i
            FROM App\Entity\User u
            LEFT JOIN u.identification i
            LEFT JOIN u.realEstateAnnouncements rea
            LEFT JOIN u.userCarAnnouncements uca
            LEFT JOIN u.realEstates re
            LEFT JOIN u.userCars uc
            WHERE u.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    private function partnerFilter(QueryBuilder $qb, PartnerQueryDto $dto): QueryBuilder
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
