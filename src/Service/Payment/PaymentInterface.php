<?php

declare(strict_types= 1);

namespace App\Service\Payment;

use App\Entity\UserTransaction;

interface PaymentInterface
{
    public const PROVIDERS = [self::CLICK, self::PAYME];
    public const CLICK = 'click';
    public const PAYME = 'payme';
    public function getPaymentLink(int $id, float $amount): string;
    public function updateUserBalance(UserTransaction $userTransaction): void;
}