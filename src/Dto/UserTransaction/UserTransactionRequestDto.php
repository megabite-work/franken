<?php

declare(strict_types=1);

namespace App\Dto\UserTransaction;

use App\Entity\UserTransaction;
use App\Service\Payment\PaymentInterface;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserTransactionRequestDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Choice(choices: UserTransaction::TYPES)]
        public string $type,
        #[Assert\NotBlank]
        #[Assert\Choice(choices: UserTransaction::FORS)]
        public string $why,
        #[Assert\NotBlank]
        #[Assert\Positive]
        public float $amount,
        #[Assert\NotBlank(allowNull: true)]
        public ?string $source,
        #[Assert\NotBlank(allowNull: true)]
        #[Assert\Choice(choices: PaymentInterface::PROVIDERS)]
        public ?string $provider = null,
    ) {}
}
