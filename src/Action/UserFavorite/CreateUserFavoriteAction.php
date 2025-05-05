<?php

declare(strict_types=1);

namespace App\Action\UserFavorite;

use App\Dto\UserFavorite\UserFavoriteDto;
use App\Dto\UserFavorite\UserFavoriteRequestDto;
use App\Entity\User;
use App\Entity\UserFavorite;
use Doctrine\ORM\EntityManagerInterface;

final class CreateUserFavoriteAction
{
    public function __construct(
        private EntityManagerInterface $em,

    ) {}

    public function __invoke(UserFavoriteRequestDto $dto, User $user): UserFavoriteDto
    {
        $userFavorite = (new UserFavorite())
            ->setTitle($dto->title)
            ->setFilter($dto->filter?->toArray())
            ->setType($dto->type)
            ->setAnnouncementId($dto->announcementId)
            ->setIsActive($dto->isActive)
            ->setUser($user);
        $this->em->persist($userFavorite);
        $this->em->flush();

        return UserFavoriteDto::fromEntity($userFavorite);
    }
}
