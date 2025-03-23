<?php

declare(strict_types=1);

namespace App\Dto\UserTransaction;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserTransactionRequestDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Choice(choices: ["input", "output"])]
        public string $type,
        #[Assert\NotBlank]
        #[Assert\Choice(choices: ["card", "tariff", "package", "announcement", "service"])]
        public string $why,
        #[Assert\NotBlank]
        #[Assert\Positive]
        public float $amount,
        #[Assert\NotBlank(allowNull: true)]
        public ?string $source,
        #[Assert\NotBlank(allowNull: true)]
        #[Assert\Choice(choices: ["click", "payme"])]
        public ?string $provider = null,
    ) {}
}
