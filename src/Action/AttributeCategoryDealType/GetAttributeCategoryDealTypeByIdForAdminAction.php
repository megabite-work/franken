<?php

declare(strict_types=1);

namespace App\Action\AttributeCategoryDealType;

use App\Dto\AttributeCategoryDealType\AttributeCategoryDealTypeForAdminDashboardDto;
use App\Repository\AttributeCategoryDealTypeRepository;

final class GetAttributeCategoryDealTypeByIdForAdminAction
{
    public function __construct(
        private AttributeCategoryDealTypeRepository $repo,
    ) {}

    public function __invoke(int $id): AttributeCategoryDealTypeForAdminDashboardDto
    {
        return AttributeCategoryDealTypeForAdminDashboardDto::fromEntity(
            $this->repo->findByIdWithAttribute($id)
        );
    }
}
