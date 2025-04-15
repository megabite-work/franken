<?php

declare(strict_types=1);

namespace App\Service\Payment;

use App\Exception\ErrorException;
use App\Service\Payment\Click\ClickPayment;
use App\Service\Payment\Payme\PaymePayment;

readonly class PaymentFactory
{
    public function __construct(
        private PaymePayment $paymePayment,
        private ClickPayment $clickPayment
    ) {}

    public function getPaymentProvider(string $provider): PaymentInterface
    {
        return match ($provider) {
            PaymentInterface::CLICK => $this->clickPayment,
            PaymentInterface::PAYME => $this->paymePayment,
            default => throw new ErrorException(
                'Payment',
                'Invalid payment type, available types: ' . implode(', ', PaymentInterface::PROVIDERS)
            ),
        };
    }
}
