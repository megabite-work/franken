<?php

declare(strict_types=1);

namespace App\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage(transport: 'playmobile')]
final class SmsNotification
{
    public function __construct(
        private string $phone,
        private string $text,
        private ?string $originator = null,
    ) {
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function getOriginator(): ?string
    {
        return $this->originator;
    }
}
