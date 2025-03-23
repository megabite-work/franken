<?php

declare(strict_types=1);

namespace App\Service\Payment\Payme;

use App\Exception\ErrorException;
use App\Service\Payment\PaymentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class PaymePayment implements PaymentInterface
{
    private string $merchantId;
    private string $login;
    private string $password;
    private string $allowedIps;

    public function __construct(#[Autowire(param: 'payme')] array $payme,)
    {
        if (
            empty($payme['merchantId']) ||
            empty($payme['login']) ||
            empty($payme['password']) ||
            empty($payme['allowedIps'])
        ) {
            throw new ErrorException('Payment', 'Invalid Payme configuration');
        }

        $this->merchantId = $payme['merchantId'];
        $this->login = $payme['login'];
        $this->password = $payme['password'];
        $this->allowedIps = $payme['allowedIps'];
    }

    public function getPaymentLink(int $id, float $amount): string
    {
        $amount *= 100;
        $paymeUrl = base64_encode("m={$this->merchantId};ac.order_id={$id};a={$amount}");

        return "https://checkout.paycom.uz/$paymeUrl";
    }
}
