<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\ErrorException;
use App\Message\SmsNotification;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class SmsNotificationService
{
    public function __construct(
        private HttpClientInterface $playmobileClient,
    ) {
    }

    public function send(SmsNotification $sms): void
    {
        $body['messages'] = $this->prepareBody($sms);

        $this->sendSms($body);
    }

    public function sendMas(array $smsMessages): void
    {
        $body['messages'] = array_map(
            fn (SmsNotification $sms) => $this->prepareBody($sms),
            $smsMessages
        );

        $this->sendSms($body);
    }

    private function sendSms(array $body): void
    {
        try {
            $response = $this->playmobileClient->request(
                'POST',
                '',
                [
                    'json' => $body,
                ]
            );

            if (200 !== $response->getStatusCode()) {
                throw new ErrorException('SMS', 'Failed to send SMS');
            }
        } catch (\Throwable $th) {
            throw new ErrorException('SMS', 'Failed to send SMS');
        }
    }

    private function prepareBody(SmsNotification $sms): array
    {
        return [
            'recipient' => $sms->getPhone(),
            'message-id' => uniqid('mulkim'),
            'sms' => [
                'originator' => $sms->getOriginator() ?? '3700',
                'content' => [
                    'text' => $sms->getText(),
                ],
            ],
        ];
    }
}
