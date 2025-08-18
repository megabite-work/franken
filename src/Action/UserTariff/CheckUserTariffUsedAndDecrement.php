<?php

declare(strict_types=1);

namespace App\Action\UserTariff;

use App\Entity\User;
use App\Exception\ErrorException;
use App\Repository\UserTariffRepository;

final class CheckUserTariffUsedAndDecrement
{
    public function __construct(
        private UserTariffRepository $repo,
    ) {
    }

    public function __invoke(User $user): ?string
    {
        $userTariff = $this->repo->findOneNotExpired($user);

        if (!$userTariff) {
            throw new ErrorException('UserTariff', 'UserTariff not found');
        }

        $userTariff->setUsed($userTariff->getUsed() - 1)
            ->setDailyUsed($userTariff->getDailyUsed() + 1);

        return $userTariff->getTariff()->getTitle()['uz'];
    }
}
