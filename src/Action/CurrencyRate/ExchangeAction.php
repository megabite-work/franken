<?php

declare(strict_types=1);

namespace App\Action\CurrencyRate;

use App\Dto\CurrencyRate\ExchangeDto;
use App\Entity\CurrencyRate;
use App\Repository\CurrencyRateRepository;

final class ExchangeAction
{
    public function __construct(
        private CurrencyRateRepository $repo,
        private UpsertCurrencyRateAction $upsertCurrencyRateAction,
    ) {
    }

    public function __invoke(ExchangeDto $dto): ExchangeDto
    {
        $currencyRate = $this->repo->findOneBy(['code' => CurrencyRate::USD]);

        if (null === $currencyRate) {
            ($this->upsertCurrencyRateAction)();
            $currencyRate = $this->repo->findOneBy(['code' => CurrencyRate::USD]);
        }
        $currency = null;
        $amount = null;

        if (CurrencyRate::UZS === $dto->currency) {
            $currency = CurrencyRate::USD;
            $amount = round($dto->amount / $currencyRate->getRate(), 2);
        } elseif (CurrencyRate::USD === $dto->currency) {
            $currency = CurrencyRate::UZS;
            $amount = round($dto->amount * $currencyRate->getRate(), 2);
        }

        return new ExchangeDto($currency, $amount);
    }
}
