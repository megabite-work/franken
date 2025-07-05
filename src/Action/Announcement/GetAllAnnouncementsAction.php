<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Announcement\AnnouncementQueryDto;
use App\Dto\Response\ListResponse;
use App\Entity\Announcement;
use App\Entity\User;
use App\Repository\AnnouncementRepository;

final class GetAllAnnouncementsAction
{
    public function __construct(
        private AnnouncementRepository $repo,
    ) {
    }

    public function __invoke(AnnouncementQueryDto $dto, ?User $user = null): ListResponse
    {
        if ($dto->count) {
            $count = $this->repo->countByFilter($dto);
            $data = compact('count');
            $pagination = null;
        } else {
            $paginator = $this->repo->findAllByQuery($dto);
            $data = $paginator->getData();
            $pagination = $paginator->getPagination();

            \array_walk_recursive($data, function (Announcement &$entity) use ($user) {
                if ($user instanceof User) {
                    $entity->setFavorite($user);
                }
                $entity = AnnouncementDto::forListAction($entity);
            });
        }

        return new ListResponse($data, $pagination);
    }
}
