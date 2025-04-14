<?php

declare(strict_types= 1);

namespace App\Service\Payment;

use App\Entity\UserTransaction;

interface PaymentInterface
{
    public function getPaymentLink(int $id, float $amount): string;
    public function updateUserBalance(UserTransaction $userTransaction): void;
}