<?php

declare(strict_types=1);

namespace App\Dto\Payment;

final class ClickResponseDto
{
    public function __construct(
        public ?int $clickTransId = null,
        public ?string $merchantTransId = null,
        public ?int $merchantPrepareId = null,
        public ?int $error = null,
        public ?string $errorNote = null,
        public ?int $merchantConfirmId = null,
    ) {
    }
}
