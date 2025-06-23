<?php

declare(strict_types=1);

namespace App\Action\ServiceRequest;

use App\Dto\ServiceRequest\ServiceRequestDto;
use App\Repository\ServiceRequestRepository;

final class GetServiceRequestByIdAction
{
    public function __construct(
        private ServiceRequestRepository $repo,
    ) {
    }

    public function __invoke(int $id): ServiceRequestDto
    {
        return ServiceRequestDto::fromEntity(
            $this->repo->findById($id)
        );
    }
}
