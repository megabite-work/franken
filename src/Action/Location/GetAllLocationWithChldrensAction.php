<?php

declare(strict_types=1);

namespace App\Action\Location;

use App\Dto\Location\LocationDto;
use App\Dto\Location\LocationQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\LocationRepository;

final class GetAllLocationWithChldrensAction
{
    public function __construct(
        private LocationRepository $repo,
    ) {
    }

    public function __invoke(LocationQueryDto $dto): ListResponse
    {
        $data = $this->repo->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = LocationDto::fromEntityWithChildren($entity);
        });

        return new ListResponse($data);
    }
}
