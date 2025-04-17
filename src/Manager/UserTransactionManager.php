<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\UserTransaction\UserTransactionDto;
use App\Dto\UserTransaction\UserTransactionQueryDto;
use App\Dto\UserTransaction\UserTransactionRequestDto;
use App\Entity\User;
use App\Entity\UserTransaction;
use App\Repository\UserTransactionRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UserTransactionManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserTransactionRepository $userTransactionRepository
    ) {}

    public function create(UserTransactionRequestDto $dto, User $user): UserTransaction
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

        return $userTransaction;
    }

    public function update(int $id, string $status): void
    {
        $userTransaction = $this->userTransactionRepository->find($id);
        $userTransaction->setStatus($status);
    }

    public function list(UserTransactionQueryDto $dto): array
    {
        return array_map(
            fn(UserTransaction $userTransaction) => UserTransactionDto::fromEntity($userTransaction),
            $this->userTransactionRepository->findByQueryDto($dto)
        );
    }

    public function show(int $id): UserTransactionDto
    {
        return UserTransactionDto::fromEntity($this->userTransactionRepository->find($id));
    }
}
