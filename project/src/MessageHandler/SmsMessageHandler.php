<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\SmsMessage;
use App\Service\SmsService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class SmsMessageHandler
{
    public function __construct(
        private SmsService $smsService
    ) {}

    public function __invoke(SmsMessage $message): void
    {
        $this->smsService->send($message->getPhone(), $message->getText());
    }
}
