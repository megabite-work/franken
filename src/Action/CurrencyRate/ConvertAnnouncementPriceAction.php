<?php

declare(strict_types=1);

namespace App\Action\CurrencyRate;

use App\Action\CurrencyRate\UpsertCurrencyRateAction;
use App\Entity\CurrencyRate;
use App\Repository\CurrencyRateRepository;

final class ConvertAnnouncementPriceAction
{
    public function __construct(
        private CurrencyRateRepository $repo,
        private UpsertCurrencyRateAction $upsertCurrencyRateAction
    ) {}

    public function __invoke(array $price, string $currency = CurrencyRate::USD): array
    {
        $currencyRate = $this->repo->findOneBy(['code' => $currency]);

        if ($currencyRate === null) {
            ($this->upsertCurrencyRateAction)();
            $currencyRate = $this->repo->findOneBy(['code' => $currency]);
        }

        if ($currency === CurrencyRate::UZS) {
            $price[CurrencyRate::USD] = round($price[CurrencyRate::UZS] / $currencyRate->getRate(), 2);
        } elseif ($currency === CurrencyRate::USD) {
            $price[CurrencyRate::UZS] = round($price[CurrencyRate::USD] * $currencyRate->getRate(), 2);
        }

        return $price;
    }
}
