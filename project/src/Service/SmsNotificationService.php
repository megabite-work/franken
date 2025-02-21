<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\ErrorException;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class SmsNotificationService
{
    public function __construct(
        private HttpClientInterface $playmobileClient
    ) {}

    public function send(string $phone, string $text): void
    {
        $body["messages"] = $this->prepareBody($phone, $text);

        $this->sendSms($body);
    }

    public function sendMas(array $smsMessages): void
    {
        $body["messages"] = array_map(function ($sms) {
            return $this->prepareBody($sms['phone'], $sms['text']);
        }, $smsMessages);

        $this->sendSms($body);
    }

    private function sendSms(array $body): void
    {
        $response = $this->playmobileClient->request(
            'POST',
            '',
            [
                'json' => $body
            ]
        );

        if ($response->getStatusCode() !== 200) {
            throw new ErrorException('SMS', 'Failed to send SMS');
        }
    }

    private function prepareBody(string $phone, string $text): array
    {
        return [
            "recipient" => $phone,
            "message-id" => uniqid('mulkim'),
            "sms" => [
                "originator" => "3700",
                "content" => [
                    "text" => $text
                ]
            ]
        ];
    }
}
