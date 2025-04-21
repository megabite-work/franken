<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\UserTransaction\UserTransactionDto;
use App\Dto\UserTransaction\UserTransactionQueryDto;
use App\Dto\UserTransaction\UserTransactionRequestDto;
use App\Entity\User;
use App\Entity\UserTransaction;
use App\Service\Payment\PaymentFactory;
use Doctrine\ORM\EntityManagerInterface;

final class UserTransactionManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private PaymentFactory $paymentFactory,
    ) {}

    public function create(UserTransactionRequestDto $dto, User $user): UserTransactionDto
    {
        $userTransaction = (new UserTransaction())
            ->setUser($user)
            ->setType($dto->type)
            ->setAmount($dto->amount)
            ->setSource($dto->source)
            ->setWhy($dto->why)
            ->setStatus(UserTransaction::STATUS_PENDING);
        $this->em->persist($userTransaction);
        $this->em->flush();

        return UserTransactionDto::fromEntity($userTransaction);
    }

    public function update(int $id, string $status): void
    {
        $userTransaction = $this->em->getRepository(UserTransaction::class)->find($id);
        $userTransaction->setStatus($status);
    }

    public function list(UserTransactionQueryDto $dto): array
    {
        return array_map(
            fn(UserTransaction $userTransaction) => UserTransactionDto::fromEntity($userTransaction),
            $this->em->getRepository(UserTransaction::class)->findByQueryDto($dto)
        );
    }

    public function show(int $id): UserTransactionDto
    {
        return UserTransactionDto::fromEntity($this->em->getRepository(UserTransaction::class)->find($id));
    }

    public function createPaymentLink(int $id, UserTransactionRequestDto $dto, User $user): string
    {
        $userTransaction = $this->em
            ->getRepository(UserTransaction::class)
            ->findOneBy(['id' => $id, 'user' => $user]);

        return $this->paymentFactory
            ->getPaymentProvider($dto->provider)
            ->getPaymentLink($userTransaction);
    }

    public function updateUserTransactionStatus(UserTransaction $userTransaction, string $status): void
    {
        $userTransaction->setStatus($status);
        
        if ($userTransaction->getType() === UserTransaction::INPUT && $status === UserTransaction::STATUS_SUCCESS) {
            $user = $userTransaction->getUser();
            $user->setBalance($user->getBalance() + $userTransaction->getAmount());
        } elseIf ($userTransaction->getType() === UserTransaction::INPUT && $status === UserTransaction::STATUS_CENCELLED) {
            $user = $userTransaction->getUser();
            $user->setBalance($user->getBalance() - $userTransaction->getAmount());
        }
    }
}
