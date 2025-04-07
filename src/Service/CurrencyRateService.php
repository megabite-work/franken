<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\CurrencyRate\CurrencyRateDto;
use App\Dto\Response\ListResponse;
use App\Repository\CurrencyRateRepository;
use App\Schedular\UpdateCurrencyRateTask;

final class CurrencyRateService
{
    public function __construct(
        private CurrencyRateRepository $currencyRateRepository,
        private UpdateCurrencyRateTask $updateCurrencyRateTask
    ) {}

    public function list(): ListResponse
    {
        $data = $this->currencyRateRepository->findAll();

        \array_walk_recursive($data, function (&$entity) {
            $entity = CurrencyRateDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function convertAnnouncementPrice(array $price, string $currency = 'usd'): array
    {
        $currencyRate = $this->currencyRateRepository->findOneBy(['code' => $currency]);
        
        if ($currencyRate === null) {
            ($this->updateCurrencyRateTask)();
            $currencyRate = $this->currencyRateRepository->findOneBy(['code' => $currency]);
        }
        
        if ($currency === 'uzs') {
            $price['usd'] = round($price['uzs'] / $currencyRate->rate, 2);
        } elseif ($currency === 'usd') {
            $price['uzs'] = round($price['usd'] * $currencyRate->rate, 2);
        }

        return $price;
    }
}
