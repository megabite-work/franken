<?php

declare(strict_types=1);

namespace App\Dto\Tariff;

use App\Entity\Tariff;
use OpenApi\Attributes as OA;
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
        #[OA\Property(type: 'string', example: 'Premium')]
        public string $title,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        #[OA\Property(type: 'integer', example: 250)]
        public int $limit,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        #[OA\Property(type: 'float', example: 10000)]
        public float $price,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 100, groups: ['create', 'update'])]
        #[OA\Property(type: 'float', example: 15)]
        public float $sale,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Choice(choices: Tariff::BILLING_CYCLES, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: Tariff::MONTHLY)]
        public string $billingCycle,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Choice(choices: Tariff::TYPES, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: Tariff::TYPE_VIEW)]
        public string $type,
        #[Groups(['create', 'update'])]
        #[Assert\DateTime(format: 'Y-m-d H:i:s', groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeImmutable $expiresAt = null,
        #[Groups(['create', 'update'])]
        #[Assert\NotNull(groups: ['create', 'update'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive = null,
    ) {}
}
