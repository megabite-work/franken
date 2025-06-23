<?php

declare(strict_types=1);

namespace App\Action\UserDevice;

use App\Dto\Response\ListResponse;
use App\Dto\UserDevice\UserDeviceDto;
use App\Dto\UserDevice\UserDeviceQueryDto;
use App\Repository\UserDeviceRepository;

final class GetAllUserDevicesAction
{
    public function __construct(
        private UserDeviceRepository $repo,
    ) {
    }

    public function __invoke(UserDeviceQueryDto $dto): ListResponse
    {
        $data = $this->repo->findByQueryDto($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = UserDeviceDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
