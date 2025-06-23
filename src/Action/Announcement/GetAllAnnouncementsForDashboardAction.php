<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Announcement\AnnouncementQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\AnnouncementRepository;

final class GetAllAnnouncementsForDashboardAction
{
    public function __construct(
        private AnnouncementRepository $repo,
    ) {
    }

    public function __invoke(AnnouncementQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = AnnouncementDto::forDashboard($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
