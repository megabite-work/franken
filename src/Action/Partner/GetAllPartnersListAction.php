<?php

declare(strict_types=1);

namespace App\Action\Partner;

use App\Dto\Partner\PartnerDto;
use App\Dto\Partner\PartnerQueryDto;
use App\Repository\PartnerRepository;

final class GetAllPartnersListAction
{
    public function __construct(
        private PartnerRepository $repo,
    ) {
    }

    public function __invoke(PartnerQueryDto $dto): array
    {
        $data = $this->repo->findAll();

        \array_walk_recursive($data, function (&$entity) {
            $entity = PartnerDto::forModeratorAction($entity);
        });

        return $data;
    }
}
