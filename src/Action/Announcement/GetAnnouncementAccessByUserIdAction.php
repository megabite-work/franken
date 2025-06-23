<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\AnnouncementAccessDto;
use App\Repository\AnnouncementAccessRepository;

final class GetAnnouncementAccessByUserIdAction
{
    public function __construct(
        private AnnouncementAccessRepository $repo,
    ) {
    }

    public function __invoke(int $id): array
    {
        return AnnouncementAccessDto::fromEntities(
            $this->repo->findByUserId($id)
        );
    }
}
