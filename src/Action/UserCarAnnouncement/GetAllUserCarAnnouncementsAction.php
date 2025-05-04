<?php

declare(strict_types=1);

namespace App\Action\UserCarAnnouncement;

use App\Dto\Response\ListResponse;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Repository\UserCarAnnouncementRepository;

final class GetAllUserCarAnnouncementsAction
{
    public function __construct(
        private UserCarAnnouncementRepository $repo,
    ) {}

    public function __invoke(UserCarAnnouncementQueryDto $dto): ListResponse
    {
        if ($dto->count) {
            $count = $this->repo->countByFilter($dto);
            $data = compact('count');
            $pagination = null;
        } else {
            $paginator = $this->repo->findAllByQuery($dto);
            $data = $paginator->getData();
            $pagination = $paginator->getPagination();

            \array_walk_recursive($data, function (&$entity) {
                $entity = UserCarAnnouncementDto::fromEntity($entity);
            });
        }

        return new ListResponse($data, $pagination);
    }
}
