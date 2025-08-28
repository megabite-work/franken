<?php

declare(strict_types=1);

namespace App\Dto\Tariff;

use App\Doctrine\Paginator\Paginator;
use App\Entity\Tariff;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class TariffQueryDto
{
    public function __construct(
        #[Assert\Length(max: 255)]
        public ?string $title = null,
        #[Assert\Choice(choices: Tariff::BILLING_CYCLES)]
        public ?string $billingCycle = null,
        #[Assert\All(
            constraints: [new Assert\Choice(choices: Tariff::TYPES)]
        )]
        #[OA\Property(type: 'array', items: new OA\Items(enum: Tariff::TYPES))]
        public ?array $types = null,
        #[Assert\Positive]
        public int $page = 1,
        #[Assert\Positive]
        public int $perPage = Paginator::ITEMS_PER_PAGE,
    ) {}
}
