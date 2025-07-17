<?php

declare(strict_types=1);

namespace App\Action\Service;

use App\Dto\Response\ListResponse;
use App\Dto\Service\ServiceForAdminDto;
use App\Dto\Service\ServiceQueryDto;
use App\Repository\ServiceRepository;

final class GetAllServiceEntitiesForAdminAction
{
    public function __construct(
        private ServiceRepository $repo,
    ) {}

    public function __invoke(ServiceQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = ServiceForAdminDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
