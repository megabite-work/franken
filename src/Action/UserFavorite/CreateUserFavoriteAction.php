<?php

declare(strict_types=1);

namespace App\Action\UserFavorite;

use App\Dto\UserFavorite\UserFavoriteRequestDto;
use App\Entity\User;
use App\Entity\UserFavorite;
use Doctrine\ORM\EntityManagerInterface;

final class CreateUserFavoriteAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(UserFavoriteRequestDto $dto, User $user): void
    {
        $userFavorite = (new UserFavorite())
            ->setTitle($dto->title)
            ->setFilter($dto->filter?->toArray())
            ->setActive($dto->isActive)
            ->setUser($user);
        $this->em->persist($userFavorite);
        $this->em->flush();
    }
}
