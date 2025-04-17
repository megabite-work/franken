<?php

declare(strict_types=1);

namespace App\Manager;

use App\Entity\Tariff;
use App\Entity\User;
use App\Entity\UserTariff;
use App\Exception\ErrorException;
use Doctrine\ORM\EntityManagerInterface;

final class UserTariffManager
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function create(User $user, Tariff $tariff): void
    {
        $userTariff = (new UserTariff())
            ->setUser($user)
            ->setTariff($tariff)
            ->setUsed($tariff->getLimit())
            ->setLimit($tariff->getLimit())
            ->setExpiresAt(new \DateTimeImmutable("+1 {$tariff->getBillingCycle()}"));
        $this->em->persist($userTariff);
    }

    public function checkUserTariffUsedAndDecrement(User $user)
    {
        $userTariff = $this->em
            ->getRepository(UserTariff::class)
            ->findOneByNotExpired($user);

        if (! $userTariff) {
            throw new ErrorException('UserTariff', 'UserTariff not found');
        }

        $userTariff->setUsed($userTariff->getUsed() - 1)
            ->setDailyUsed($userTariff->getDailyUsed() + 1);
    }

    public function resetExpiredUserTariffs()
    {
        $this->em
            ->getRepository(UserTariff::class)
            ->resetExpiredUserTariffs();
    }
}
