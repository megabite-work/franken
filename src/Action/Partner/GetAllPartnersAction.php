<?php

declare(strict_types=1);

namespace App\Action\Partner;

use App\Dto\Partner\PartnerDto;
use App\Dto\Partner\PartnerQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\PartnerRepository;

final class GetAllPartnersAction
{
    public function __construct(
        private PartnerRepository $repo,
    ) {
    }

    public function __invoke(PartnerQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = PartnerDto::forListAction($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
