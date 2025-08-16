<?php

declare(strict_types=1);

namespace App\Action\Staff;

use App\Dto\Announcement\AnnouncementDto;
use App\Repository\AnnouncementRepository;

final readonly class GetAnnouncementByModeratorAction
{
    public function __construct(
        private AnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, int $announcementId): ?AnnouncementDto
    {
        return AnnouncementDto::forShowAction($this->repo->findByModerator($announcementId, $id));
    }
}
