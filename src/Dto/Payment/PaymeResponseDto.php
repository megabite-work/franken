<?php

declare(strict_types=1);

namespace App\Dto\Payment;

final class PaymeResponseDto
{
    public function __construct(
        public string $jsonrpc = '2.0',
        public ?int $id = null,
        public ?array $result = null,
        public ?array $error = null,
    ) {
    }
}
