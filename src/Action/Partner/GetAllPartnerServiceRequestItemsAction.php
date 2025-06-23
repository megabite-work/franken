<?php

declare(strict_types=1);

namespace App\Action\Partner;

use App\Dto\Partner\PartnerServiceRequestItemDto;
use App\Dto\Partner\PartnerServiceRequestItemQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\ServiceRequestItemRepository;

final class GetAllPartnerServiceRequestItemsAction
{
    public function __construct(
        private ServiceRequestItemRepository $repo,
    ) {
    }

    public function __invoke(int $id, PartnerServiceRequestItemQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllPartnerServiceRequestItemsByQuery($id, $dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = PartnerServiceRequestItemDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
