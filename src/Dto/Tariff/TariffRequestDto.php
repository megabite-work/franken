<?php

declare(strict_types=1);

namespace App\Dto\Tariff;

use App\Entity\Tariff;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;;

#[UniqueEntity(['title'], entityClass: Tariff::class, groups: ['create'])]
final readonly class TariffRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        public string $title = 'Premium',
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        public int $limit = 254,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        public int $price = 10000,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        public int $sale = 15,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Choice(choices: Tariff::BILLING_CYCLES, groups: ['create', 'update'])]
        public string $billingCycle = Tariff::MONTHLY,
        #[Groups(['create', 'update'])]
        #[Assert\DateTime(format: 'Y-m-d H:i:s', groups: ['create', 'update'])]
        public ?\DateTimeImmutable $expiresAt = null,
        #[Groups(['create', 'update'])]
        #[Assert\NotNull(groups: ['create', 'update'])]
        public ?bool $isActive = true,
    ) {}
}
