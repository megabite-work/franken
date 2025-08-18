<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\User\UserDto;
use App\Repository\AnnouncementAccessRepository;

final class GetAnnouncementAccessesByUserAction
{
    public function __construct(
        private AnnouncementAccessRepository $repo,
    ) {
    }

    public function __invoke(int $id): UserDto
    {
        return UserDto::forShowContact(
            $this->repo->find($id)
        );
    }
}
