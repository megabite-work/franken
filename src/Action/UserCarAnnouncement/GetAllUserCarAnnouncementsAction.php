<?php

declare(strict_types=1);

namespace App\Action\UserCarAnnouncement;

use App\Dto\Response\ListResponse;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Entity\User;
use App\Entity\UserFavorite;
use App\Repository\UserCarAnnouncementRepository;
use App\Repository\UserFavoriteRepository;

final class GetAllUserCarAnnouncementsAction
{
    public function __construct(
        private UserCarAnnouncementRepository $repo,
        private UserFavoriteRepository $userFavoriteRepo,
    ) {}

    public function __invoke(UserCarAnnouncementQueryDto $dto, ?User $user = null): ListResponse
    {
        if ($dto->count) {
            $count = $this->repo->countByFilter($dto);
            $data = compact('count');
            $pagination = null;
        } else {
            $paginator = $this->repo->findAllByQuery($dto);
            $data = $paginator->getData();
            $pagination = $paginator->getPagination();
            $favorites = $this->userFavoriteRepo->findAnnouncementIdsByUserAndType(UserFavorite::TYPE_USER_CAR, $user);

            \array_walk_recursive($data, function (&$entity) use ($favorites, $user) {
                if ($user instanceof User) {
                    $isFavorite = \in_array($entity->getId(), $favorites, true);
                    $entity->setIsFavorite($isFavorite);
                }
                $entity = UserCarAnnouncementDto::fromEntity($entity);
            });
        }

        return new ListResponse($data, $pagination);
    }
}
