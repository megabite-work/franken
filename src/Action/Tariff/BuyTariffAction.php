<?php

declare(strict_types=1);

namespace App\Action\Tariff;

use App\Action\UserTariff\CreateAndPersistUserTariffAction;
use App\Action\UserTransaction\CreateAndPersistUserTransactionAction;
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
        private CreateAndPersistUserTransactionAction $createAndPersistUserTransactionAction,
    ) {}

    public function __invoke(int $id, User $user): void
    {
        $tariff = $this->repo->find($id);
        $price = round($tariff->getPrice() * (1 - $tariff->getSale() / 100), 2);

        if ($user->getBalance() < $price) {
            throw new ErrorException('Tariff', 'Not enough balance');
        }

        ($this->createAndPersistUserTariffAction)($user, $tariff);
        $user->setBalance($user->getBalance() - $price);
        ($this->createAndPersistUserTransactionAction)(
            $user,
            UserTransaction::OUTPUT,
            $price,
            UserTransaction::FOR_TARIFF,
            $tariff->getId(),
            UserTransaction::STATUS_SUCCESS
        );
        $this->em->flush();
    }
}
