<?php

declare(strict_types=1);

namespace App\Action\Staff;

use App\Dto\Staff\StaffDto;
use App\Repository\StaffRepository;

final class GetStaffByIdAction
{
    public function __construct(
        private StaffRepository $repo,
    ) {
    }

    public function __invoke(int $id): StaffDto
    {
        return StaffDto::fromEntity(
            $this->repo->findById($id)
        );
    }
}
