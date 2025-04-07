<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\CurrencyRate\CurrencyRateDto;
use App\Dto\Response\ListResponse;
use App\Repository\CurrencyRateRepository;

final class CurrencyRateService
{
    public function __construct(
        private CurrencyRateRepository $currencyRateRepository
    ) {}

    public function list(): ListResponse
    {
        $data = $this->currencyRateRepository->findAll();

        \array_walk_recursive($data, function (&$entity) {
            $entity = CurrencyRateDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
