<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Dto\Response\ListResponse;
use App\Entity\User;
use App\Repository\RealEstateAnnouncementRepository;
use App\Repository\UserFavoriteRepository;

final class GetAllRealEstateAnnouncementsAction
{
    public function __construct(
        private RealEstateAnnouncementRepository $repo,
        private UserFavoriteRepository $userFavoriteRepo,
    ) {}

    public function __invoke(RealEstateAnnouncementQueryDto $dto, ?User $user = null): ListResponse
    {
        if ($dto->count) {
            $count = $this->repo->countByFilter($dto);
            $data = compact('count');
            $pagination = null;
        } else {
            $paginator = $this->repo->findAllByQuery($dto);
            $data = $paginator->getData();
            $pagination = $paginator->getPagination();
            
            \array_walk_recursive($data, function (&$entity) use ($user) {
                if ($user instanceof User) {
                    $entity->setIsFavorite($user);
                }
                $entity = RealEstateAnnouncementDto::fromEntity($entity);
            });
        }

        return new ListResponse($data, $pagination);
    }
}
