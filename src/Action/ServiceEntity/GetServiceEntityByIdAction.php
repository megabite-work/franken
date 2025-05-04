<?php

declare(strict_types=1);

namespace App\Action\ServiceEntity;

use App\Dto\Service\ServiceDto;
use App\Repository\ServiceRepository;

final class GetServiceEntityByIdAction
{
    public function __construct(
        private ServiceRepository $repo,
    ) {}

    public function __invoke(int $id): ServiceDto
    {
        return ServiceDto::fromEntity(
            $this->repo->findById($id)
        );
    }
}
