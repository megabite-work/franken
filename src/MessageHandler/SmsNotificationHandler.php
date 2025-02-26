<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\SmsNotification;
use App\Service\SmsNotificationService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(fromTransport: 'playmobile')]
final class SmsNotificationHandler
{
    public function __construct(
        private SmsNotificationService $smsNotificationService
    ) {}

    public function __invoke(SmsNotification $message): void
    {
        $this->smsNotificationService->send($message->getPhone(), $message->getText());
    }
}
