<?php

declare(strict_types=1);

namespace App\Action\UserTariff;

use App\Entity\Tariff;
use App\Entity\User;
use App\Entity\UserTariff;
use Doctrine\ORM\EntityManagerInterface;

final class CreateAndPersistUserTariffAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(User $user, Tariff $tariff): void
    {
        $userTariff = (new UserTariff())
            ->setUser($user)
            ->setTariff($tariff)
            ->setUsed($tariff->getLimit())
            ->setLimit($tariff->getLimit())
            ->setExpiresAt(new \DateTimeImmutable("+1 {$tariff->getBillingCycle()}"));
        $this->em->persist($userTariff);
    }
}
