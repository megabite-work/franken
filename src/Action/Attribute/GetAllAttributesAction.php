<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeCategoryDealTypeForAdminDashboardDto;
use App\Dto\Attribute\AttributeQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\AttributeCategoryDealTypeRepository;

final class GetAllAttributesAction
{
    public function __construct(
        private AttributeCategoryDealTypeRepository $repo,
    ) {}

    public function __invoke(AttributeQueryDto $dto): ListResponse
    {
        // dd($dto);
        $data = $this->repo->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = AttributeCategoryDealTypeForAdminDashboardDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
