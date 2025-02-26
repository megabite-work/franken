<?php

declare(strict_types=1);

namespace App\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage(transport: 'playmobile')]
final class SmsNotification
{
    public function __construct(
        private string $phone,
        private mixed $data
    ) {}

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getData(): mixed
    {
        return $this->data;
    }
}
