<?php

namespace App\Controller\Webhook;

use App\Controller\AbstractController;
use App\Dto\Payment\ClickRequstDto;
use App\Dto\Payment\PaymeRequestDto;
use App\Service\Payment\Click\ClickPayment;
use App\Service\Payment\Payme\PaymePayment;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/webhooks', name: 'payment_webhooks_', format: 'json')]
class PaymentController extends AbstractController
{
    #[Route('/click', name: 'click', methods: ['POST'])]
    public function click(#[MapRequestPayload] ClickRequstDto $dto, ClickPayment $clickPayment): JsonResponse
    {
        return $this->json($clickPayment($dto));
    }

    #[Route('/payme', name: 'payme', methods: ['POST'])]
    public function payme(#[MapRequestPayload] PaymeRequestDto $dto, PaymePayment $paymePayment): JsonResponse
    {
        return $this->json($paymePayment($dto));
    }
}
