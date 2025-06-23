<?php

declare(strict_types=1);

namespace App\Dto\Payment;

final readonly class ClickRequstDto
{
    public function __construct(
        public ?int $clickTransId = null,
        public ?int $serviceId = null,
        public ?int $clickPaydocId = null,
        public ?string $merchantTransId = null,
        public ?int $merchantPrepareId = null,
        public ?float $amount = null,
        public ?int $action = null,
        public ?int $error = null,
        public ?string $errorNote = null,
        public ?string $signTime = null,
        public ?string $signString = null,
    ) {
    }
}
