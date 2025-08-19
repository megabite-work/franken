<?php

declare(strict_types=1);

namespace App\Action\ServiceRequest;

use App\Dto\ServiceRequest\ServiceRequestQueryDto;
use App\Repository\ServiceRequestRepository;

final class GetSummaryServiceRequestsAction
{
    public function __construct(
        private ServiceRequestRepository $repo,
    ) {
    }

    public function __invoke(ServiceRequestQueryDto $dto): array
    {
        $summary = $this->repo->getSummary($dto);

        return $summary;
    }
}
