<?php

declare(strict_types=1);

namespace App\Action\CurrencyRate;

use App\Dto\CurrencyRate\CurrencyRateDto;
use App\Dto\Response\ListResponse;
use App\Repository\CurrencyRateRepository;

final class GetAllCurrencyRatesAction
{
    public function __construct(
        private CurrencyRateRepository $repo,
        private UpsertCurrencyRateAction $upsertCurrencyRateAction,
    ) {
    }

    public function __invoke(): ListResponse
    {
        $data = $this->repo->findAll();

        if ([] === $data) {
            ($this->upsertCurrencyRateAction)();
            $data = $this->repo->findAll();
        }

        \array_walk_recursive($data, function (&$entity) {
            $entity = CurrencyRateDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
