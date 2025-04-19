<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Response\ListResponse;
use App\Dto\UserFavorite\UserFavoriteDto;
use App\Dto\UserFavorite\UserFavoriteQueryDto;
use App\Dto\UserFavorite\UserFavoriteRequestDto;
use App\Entity\RealEstateAnnouncement;
use App\Entity\User;
use App\Entity\UserCarAnnouncement;
use App\Entity\UserFavorite;
use Doctrine\ORM\EntityManagerInterface;

final class UserFavoriteManager
{
    public function __construct(
        private EntityManagerInterface $em,

    ) {}

    public function create(UserFavoriteRequestDto $dto, User $user): void
    {
        $userFavorite = (new UserFavorite())
            ->setTitle($dto->title)
            ->setFilter($dto->filter?->toArray())
            ->setType($dto->type)
            ->setAnnouncementId($dto->announcementId)
            ->setIsActive($dto->isActive)
            ->setUser($user);
        $this->em->persist($userFavorite);
    }

    public function update(int $id, UserFavoriteRequestDto $dto): void
    {
        $userFavorite = $this->em->getRepository(UserFavorite::class)->find($id);
        $userFavorite->setTitle($dto->title)
            ->setFilter($dto->filter?->toArray())
            ->setType($dto->type)
            ->setAnnouncementId($dto->announcementId)
            ->setIsActive($dto->isActive);
    }

    public function delete(int $id): void
    {
        $userFavorite = $this->em->getRepository(UserFavorite::class)->find($id);
        $this->em->remove($userFavorite);
    }

    public function list(UserFavoriteQueryDto $dto, User $user): ListResponse
    {
        $data = $this->em->getRepository(UserFavorite::class)->findAllByQuery($dto, $user);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $recentCount = null;

            if ($entity->getAnnouncementId() !== null) {
                $recentCount = $this->getRecentAnnouncementCountByUserFavoriteType($entity);
            }

            $entity = UserFavoriteDto::fromEntity($entity, $recentCount);
        });

        return new ListResponse($data);
    }

    public function show(int $id): UserFavoriteDto
    {
        return UserFavoriteDto::fromEntity(
            $this->em->getRepository(UserFavorite::class)->find($id)
        );
    }

    public function getRecentAnnouncementCountByUserFavoriteType(UserFavorite $userFavorite): int
    {
        if ($userFavorite->getType() === UserFavorite::TYPE_USER_CAR) {
            return $this->em
                ->getRepository(UserCarAnnouncement::class)
                ->getRecentAnnouncementCountByUserFavorite($userFavorite);
        }

        return $this->em
            ->getRepository(RealEstateAnnouncement::class)
            ->getRecentAnnouncementCountByUserFavorite($userFavorite);
    }
}
