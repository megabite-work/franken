<?php

declare(strict_types=1);

namespace App\Dto\Tariff;

use App\Entity\Tariff;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class TariffQueryDto
{
    public function __construct(
        #[Assert\Length(max: 255)]
        public ?string $title = null,
        #[Assert\Choice(choices: Tariff::BILLING_CYCLES)]
        public ?string $billingCycle = null,
        #[Assert\Choice(choices: Tariff::TYPES)]
        public ?string $type = null,
    ) {
    }
}
