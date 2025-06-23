<?php

declare(strict_types=1);

namespace App\Dto\UserTransaction;

use App\Service\Payment\PaymentInterface;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserTransactionRequestDto
{
    public function __construct(
        #[Groups(['payment_link'])]
        #[Assert\NotBlank(groups: ['payment_link'])]
        #[Assert\Positive(groups: ['payment_link'])]
        #[Assert\Range(min: 1000, max: 10000000, groups: ['payment_link'])]
        #[OA\Property(type: 'float', example: 10000)]
        public float $amount,
        #[Groups(['payment_link'])]
        #[Assert\NotBlank(groups: ['payment_link'])]
        #[Assert\Choice(choices: PaymentInterface::PROVIDERS, groups: ['payment_link'])]
        #[OA\Property(type: 'string', example: PaymentInterface::PAYME)]
        public string $provider,
    ) {
    }
}
