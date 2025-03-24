<?php

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Dto\Payment\ClickRequstDto;
use App\Dto\Payment\PaymeRequestDto;
use App\Service\Payment\Click\ClickPayment;
use App\Service\Payment\Payme\PaymePayment;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/payments', format: 'json')]
class PaymentController extends AbstractController
{
    #[Route('/click/prepare', methods: ['POST'])]
    public function prepare(#[MapRequestPayload] ClickRequstDto $dto, ClickPayment $clickPayment): JsonResponse
    {
        return $this->json($clickPayment->prepare($dto));
    }

    #[Route('/click/complete', methods: ['POST'])]
    public function complete(#[MapRequestPayload] ClickRequstDto $dto, ClickPayment $clickPayment): JsonResponse
    {
        return $this->json($clickPayment->complete($dto));
    }

    #[Route('/payme/webhook', methods: ['POST'])]
    public function paymeWebhook(#[MapRequestPayload] PaymeRequestDto $dto, PaymePayment $paymePayment): JsonResponse
    {
        return $this->json($paymePayment($dto));
    }
}
