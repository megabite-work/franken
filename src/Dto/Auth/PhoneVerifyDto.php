<?php

declare(strict_types=1);

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class PhoneVerifyDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Regex('/^(\+?[1-9]\d{1,14}$/')]
        public readonly string $phone,
    ) {}
}
