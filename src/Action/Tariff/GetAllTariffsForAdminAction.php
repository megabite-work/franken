<?php

declare(strict_types=1);

namespace App\Action\Tariff;

use App\Dto\Response\ListResponse;
use App\Dto\Tariff\TariffDto;
use App\Dto\Tariff\TariffQueryDto;
use App\Repository\TariffRepository;

final class GetAllTariffsForAdminAction
{
    public function __construct(
        private TariffRepository $repo,
    ) {}

    public function __invoke(TariffQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQueryForAdmin($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = TariffDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
