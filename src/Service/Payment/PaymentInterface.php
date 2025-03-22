<?php

declare(strict_types= 1);

namespace App\Service\Payment;

interface PaymentInterface
{
    public function getPaymentLink(int $id, float $amount): string;
}