<?php

declare(strict_types=1);

namespace App\Service\Payment\Payme;

use App\Exception\ErrorException;
use App\Service\Payment\PaymentInterface;

class PaymePayment implements PaymentInterface
{
    private int $merchantId;
    private string $login;
    private string $password;
    private array $allowedIps;

    public function __construct(array $config)
    {
        if (
            empty($config['merchantId']) ||
            empty($config['login']) ||
            empty($config['password']) ||
            empty($config['allowedIps'])
        ) {
            throw new ErrorException('Payment', 'Invalid Payme configuration');
        }

        $this->merchantId = $config['merchantId'];
        $this->login = $config['login'];
        $this->password = $config['password'];
        $this->allowedIps = $config['allowedIps'];
    }

    public function getPaymentLink(int $id, float $amount): string
    {
        $amount *= 100;
        $paymeUrl = base64_encode("m={$this->merchantId};ac.order_id={$id};a={$amount}");

        return "https://checkout.paycom.uz/$paymeUrl";
    }
}
