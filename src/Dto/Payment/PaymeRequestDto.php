<?php

declare(strict_types=1);

namespace App\Dto\Payment;

final readonly class PaymeRequestDto
{
    public function __construct(
        public int $id,
        public string $method,
        public array $params,
    ) {
    }
}
