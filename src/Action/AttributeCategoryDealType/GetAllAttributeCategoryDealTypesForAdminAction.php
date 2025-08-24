<?php

declare(strict_types=1);

namespace App\Action\AttributeCategoryDealType;

use App\Dto\AttributeCategoryDealType\AttributeCategoryDealTypeForAdminDashboardDto;
use App\Dto\AttributeCategoryDealType\AttributeCategoryDealTypeQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\AttributeCategoryDealTypeRepository;

final class GetAllAttributeCategoryDealTypesForAdminAction
{
    public function __construct(
        private AttributeCategoryDealTypeRepository $repo,
    ) {}

    public function __invoke(AttributeCategoryDealTypeQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllForAdminByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = AttributeCategoryDealTypeForAdminDashboardDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
