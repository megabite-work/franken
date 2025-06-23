<?php

declare(strict_types=1);

namespace App\Action\Tariff;

use App\Action\UserTariff\CreateAndPersistUserTariffAction;
use App\Entity\User;
use App\Entity\UserTransaction;
use App\Exception\ErrorException;
use App\Repository\TariffRepository;
use Doctrine\ORM\EntityManagerInterface;

final class BuyTariffAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private TariffRepository $repo,
        private CreateAndPersistUserTariffAction $createAndPersistUserTariffAction,
    ) {
    }

    public function __invoke(int $id, User $user): void
    {
        $tariff = $this->repo->find($id);

        if ($user->getBalance() < $tariff->getTotalPrice()) {
            throw new ErrorException('Tariff', 'Not enough balance');
        }

        ($this->createAndPersistUserTariffAction)($user, $tariff);
        $userTransaction = UserTransaction::createOutput($user, $tariff);
        $this->em->persist($userTransaction);
        $this->em->flush();
    }
}
