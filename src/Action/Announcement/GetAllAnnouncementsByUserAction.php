<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\AnnouncementDto;
use App\Repository\AnnouncementRepository;

final class GetAllAnnouncementsByUserAction
{
    public function __construct(
        private AnnouncementRepository $repo,
    ) {}

    public function __invoke(int $userId): array
    {
        return AnnouncementDto::fromArrayCustomer($this->repo->findByUserId($userId));
    }
}
