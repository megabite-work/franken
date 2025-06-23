<?php

declare(strict_types=1);

namespace App\Action\ServiceRequest;

use App\Dto\Response\ListResponse;
use App\Dto\ServiceRequest\ServiceRequestDto;
use App\Dto\ServiceRequest\ServiceRequestQueryDto;
use App\Repository\ServiceRequestRepository;

final class GetAllServiceRequestsAction
{
    public function __construct(
        private ServiceRequestRepository $repo,
    ) {
    }

    public function __invoke(ServiceRequestQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = ServiceRequestDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
