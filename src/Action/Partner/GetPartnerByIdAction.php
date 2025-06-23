<?php

declare(strict_types=1);

namespace App\Action\Partner;

use App\Dto\Partner\PartnerDto;
use App\Repository\PartnerRepository;

final class GetPartnerByIdAction
{
    public function __construct(
        private PartnerRepository $repo,
    ) {
    }

    public function __invoke(int $id): PartnerDto
    {
        return PartnerDto::forCreateAction(
            $this->repo->findById($id)
        );
    }
}
