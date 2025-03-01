<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Base\ListResponseDto;
use App\Dto\UserFavorite\UserFavoriteDto;
use App\Dto\UserFavorite\UserFavoriteQueryDto;
use App\Dto\UserFavorite\UserFavoriteRequestDto;
use App\Entity\User;
use App\Entity\UserFavorite;
use App\Repository\UserFavoriteRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UserFavoriteService
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserFavoriteRepository $userFavoriteRepository
    ) {}

    public function create(UserFavoriteRequestDto $dto, User $user): void
    {
        $userFavorite = (new UserFavorite())
            ->setTitle($dto->title)
            ->setSearch($dto->search)
            ->setIsActive($dto->isActive)
            ->setUser($user);
        $this->em->persist($userFavorite);
        $this->em->flush();
    }

    public function update(int $id, UserFavoriteRequestDto $dto): void
    {
        $userFavorite = $this->userFavoriteRepository->find($id);
        $userFavorite->setTitle($dto->title)
            ->setSearch($dto->search)
            ->setIsActive($dto->isActive);
        $this->em->flush();
    }

    public function list(UserFavoriteQueryDto $dto): ListResponseDto
    {
        $data = $this->userFavoriteRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = UserFavoriteDto::fromEntity($entity);
        });

        return new ListResponseDto($data);
    }

    public function show(int $id): UserFavoriteDto
    {
        return UserFavoriteDto::fromEntity(
            $this->userFavoriteRepository->find($id)
        );
    }

    public function delete(int $id): void
    {
        $userFavorite = $this->userFavoriteRepository->find($id);
        $this->em->remove($userFavorite);
        $this->em->flush();
    }
}
