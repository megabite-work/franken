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
use App\Repository\AnnouncementRepository;
use App\Repository\UserFavoriteRepository;

final class GetAllUserFavoritesByUserAction
{
    public function __construct(
        private UserFavoriteRepository $repo,
        private AnnouncementRepository $announcementRepository,
    ) {}

    public function __invoke(UserFavoriteQueryDto $dto, User $user): ListResponse
    {
        $data = $this->repo->findAllFavoritesByUser($user, $dto->isSearch);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            if ($dto->isSearch) {
                $recentCount = $this->announcementRepository->getRecentAnnouncementCountByUserFavorite($entity);
                $entity = UserFavoriteDto::forSearch($entity, $recentCount);
            } else {
                $entity = $entity->getAnnouncement() instanceof RealEstateAnnouncement
                    ? RealEstateAnnouncementDto::fromEntity($entity->getAnnouncement())
                    : UserCarAnnouncementDto::fromEntity($entity->getAnnouncement());
            }
        });

        return new ListResponse($data);
    }
}
