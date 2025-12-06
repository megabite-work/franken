<?php

declare(strict_types=1);

namespace App\Message\Query\V1\DeviceToken;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage]
final readonly class GetDeviceTokenQuery
{
    public function __construct(
        public readonly string $token
    ) {}
}
