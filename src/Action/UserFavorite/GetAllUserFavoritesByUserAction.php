<?php

declare(strict_types=1);

namespace App\Action\UserFavorite;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\Response\ListResponse;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Dto\UserFavorite\UserFavoriteDto;
use App\Dto\UserFavorite\UserFavoriteQueryDto;
use App\Entity\RealEstateAnnouncement;
use App\Entity\User;
use App\Entity\UserFavorite;
use App\Repository\RealEstateAnnouncementRepository;
use App\Repository\UserCarAnnouncementRepository;
use App\Repository\UserFavoriteRepository;

final class GetAllUserFavoritesByUserAction
{
    public function __construct(
        private UserFavoriteRepository $repo,
        private RealEstateAnnouncementRepository $realEstateAnnouncementRepository,
        private UserCarAnnouncementRepository $userCarAnnouncementRepository

    ) {}

    public function __invoke(UserFavoriteQueryDto $dto, User $user): ListResponse
    {
        $data = $dto->isSearch
            ? $this->getSearchList($dto, $user)
            : $this->getAnnouncementList($user);

        return new ListResponse($data);
    }

    private function getSearchList(UserFavoriteQueryDto $dto, User $user): array
    {
        $data = $this->repo->findAllSearchByQuery($dto, $user);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $recentCount = $this->getRecentAnnouncementCountByUserFavoriteType($entity);
            $entity = UserFavoriteDto::fromEntity($entity, $recentCount);
        });

        return $data;
    }

    private function getAnnouncementList(User $user): array
    {
        $realEstateAnnouncementIds = [];
        $userCarAnnouncementIds = [];
        $favoriteAnnouncemnts = $this->repo->findBy(['user' => $user, 'title' => null, 'filter' => null]);

        foreach ($favoriteAnnouncemnts as $favorite) {
            if ($favorite->getType() === UserFavorite::TYPE_REAL_ESTATE) {
                $realEstateAnnouncementIds[] = $favorite->getAnnouncementId();
            } else {
                $userCarAnnouncementIds[] = $favorite->getAnnouncementId();
            }
        }

        $realEstateAnnouncements = array_values($this->realEstateAnnouncementRepository->findAllIndexedById($realEstateAnnouncementIds));
        $userCarAnnouncements = array_values($this->userCarAnnouncementRepository->findAllIndexedById($userCarAnnouncementIds));
        $data = array_merge($realEstateAnnouncements, $userCarAnnouncements);

        \array_walk_recursive($data, function (&$entity) {
            $entity = $entity instanceof RealEstateAnnouncement
                ? RealEstateAnnouncementDto::fromEntity($entity)
                : UserCarAnnouncementDto::fromEntity($entity);
        });

        return $data;
    }

    private function getRecentAnnouncementCountByUserFavoriteType(UserFavorite $userFavorite): int
    {
        if ($userFavorite->getType() === UserFavorite::TYPE_USER_CAR) {
            return $this->userCarAnnouncementRepository
                ->getRecentAnnouncementCountByUserFavorite($userFavorite);
        }

        return $this->realEstateAnnouncementRepository
            ->getRecentAnnouncementCountByUserFavorite($userFavorite);
    }
}
