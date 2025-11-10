<?php

namespace App\Repository;

use App\Doctrine\Paginator\Paginator;
use App\Dto\User\UserQueryDto;
use App\Entity\User;
use App\Entity\UserTransaction;
use App\Service\PhoneNumberSanitizer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Security\User\UserLoaderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements UserLoaderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function loadUserByIdentifier(string $identifier): ?User
    {
        return $this
            ->getEntityManager()
            ->createQuery(
                'SELECT u 
                FROM App\Entity\User u 
                WHERE u.phone = :identifier'
            )
            ->setParameter('identifier', PhoneNumberSanitizer::sanitize($identifier))
            ->getOneOrNullResult();
    }

    public function findAllByQuery(UserQueryDto $dto): Paginator
    {
        $qb = $this->createQueryBuilder('u')
            ->select('u, i, ut, a, anac, uta')
            ->leftJoin('u.identification', 'i')
            ->leftJoin('u.userTransactions', 'ut', 'WITH', 'ut.status = :status')
            ->leftJoin('u.announcements', 'a')
            ->leftJoin('u.announcementAccesses', 'anac')
            ->leftJoin('u.userTariffs', 'uta')
            ->setParameter('status', UserTransaction::STATUS_SUCCESS);
        $qb = $this->filter($qb, $dto);

        return new Paginator($qb, $dto->page, $dto->perPage);
    }

    public function findById(int $id)
    {
        $dql = 'SELECT u, i, a, re, uc
            FROM App\Entity\User u
            LEFT JOIN u.identification i
            LEFT JOIN u.announcements a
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
        $dql = 'SELECT u, i, a, re, uc
            FROM App\Entity\User u
            LEFT JOIN u.identification i
            LEFT JOIN u.announcements a WITH a.status = :status
            LEFT JOIN u.realEstates re
            LEFT JOIN u.userCars uc
            WHERE u.id = :id';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('id', $id)
            ->setParameter('status', 'active')
            ->getOneOrNullResult();
    }

    public function getAllUsersSummary()
    {
        $qb = $this->createQueryBuilder('u')
            ->select([
                'COUNT(u.id) as count',
                'COUNT(CASE WHEN u.identification IS NOT NULL THEN 1 ELSE 0 END) as identifiedCount',
                '(COUNT(u.id) - COUNT(CASE WHEN u.identification IS NOT NULL THEN 1 ELSE 0 END)) as noIdentifiedCount',
                'COALESCE(SUM(u.balance), 0) as balance',
                'COUNT(CASE WHEN u.isEnabledPushNotification = true THEN 1 ELSE 0 END) as countEnabledPushNotification',
                '(SELECT COUNT(a2.id) FROM App\Entity\Announcement a2 WHERE a2.user = u) as announcementCount',
                '(SELECT COUNT(anac2.id) FROM App\Entity\AnnouncementAccess anac2 WHERE anac2.user = u) as announcementAccessCount',
                '(SELECT COALESCE(SUM(ut2.amount), 0) FROM App\Entity\UserTransaction ut2 WHERE ut2.user = u AND ut2.status = :status) as usedBalance',
                '(SELECT COUNT(uta2.id) FROM App\Entity\UserTariff uta2 WHERE uta2.user = u) as userTariffCount'
            ])
            ->groupBy('u.id')
            ->setParameter('status', UserTransaction::STATUS_SUCCESS);

        return $qb->getQuery()->getOneOrNullResult();
    }

    private function filter(QueryBuilder $qb, UserQueryDto $dto): QueryBuilder
    {
        if ($dto->dateFrom) {
            $qb->andWhere('u.createdAt >= :dateFrom')
                ->setParameter('dateFrom', (new \DateTime($dto->dateFrom))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->dateTo) {
            $qb->andWhere('u.createdAt <= :dateTo')
                ->setParameter('dateTo', (new \DateTime($dto->dateTo))->setTime(0, 0, 0)->format('Y-m-d H:i:s'));
        }
        if ($dto->usedBalanceFrom || $dto->usedBalanceTo) {
            $qb->leftJoin('u.userTransactions', 'ut_calc')
                ->addSelect('ABS(COALESCE(SUM(ut_calc.amount), 0) - u.balance) as HIDDEN usedBalance')
                ->groupBy('u.id, i.id, a.id, anac.id, uta.id');

            if ($dto->usedBalanceFrom) {
                $qb->having('usedBalance >= :usedBalanceFrom')
                    ->setParameter('usedBalanceFrom', $dto->usedBalanceFrom);
            }
            if ($dto->usedBalanceTo) {
                $qb->having('usedBalance <= :usedBalanceTo')
                    ->setParameter('usedBalanceTo', $dto->usedBalanceTo);
            }
        }
        if ($dto->balanceFrom) {
            $qb->andWhere('u.balance >= :balanceFrom')
                ->setParameter('balanceFrom', $dto->balanceFrom);
        }
        if ($dto->balanceTo) {
            $qb->andWhere('u.balance <= :balanceTo')
                ->setParameter('balanceTo', $dto->balanceTo);
        }
        if ($dto->isIdentified !== null) {
            if ($dto->isIdentified) {
                $qb->andWhere('u.identification IS NOT NULL');
            } else {
                $qb->andWhere('u.identification IS NULL');
            }
        }
        if ($dto->isEnabledPushNotification !== null) {
            $qb->andWhere('u.isEnabledPushNotification = :isEnabledPushNotification')
                ->setParameter('isEnabledPushNotification', $dto->isEnabledPushNotification);
        }

        return $qb;
    }
}
