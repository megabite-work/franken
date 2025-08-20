<?php

declare(strict_types=1);

namespace App\Dto\CurrencyRate;

use App\Entity\CurrencyRate;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ExchangeDto
{
    public function __construct(
        #[OA\Property(type: 'string', example: CurrencyRate::USD)]
        #[Assert\NotBlank]
        #[Assert\Choice(choices: [CurrencyRate::USD, CurrencyRate::UZS])]
        public string $currency,
        #[OA\Property(type: 'float', example: 12897.25)]
        #[Assert\NotBlank]
        #[Assert\GreaterThan(value: 0)]
        #[Assert\Positive]
        public float $amount,
    ) {}
}
