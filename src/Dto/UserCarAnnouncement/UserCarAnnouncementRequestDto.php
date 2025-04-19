<?php

declare(strict_types=1);

namespace App\Dto\UserCarAnnouncement;

use App\Entity\CurrencyRate;
use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserCarAnnouncementRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Exists('App\Entity\Category', groups: ['create', 'update'])]
        public ?int $categoryId,
        #[Groups(['create', 'update'])]
        #[Exists('App\Entity\Service', groups: ['create', 'update'])]
        public ?int $serviceId,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Collection(fields: [
            CurrencyRate::UZS => [new Assert\PositiveOrZero(groups: ['create', 'update'])],
            CurrencyRate::USD => [new Assert\PositiveOrZero(groups: ['create', 'update'])]
        ], groups: ['create', 'update'])]
        public array $price,
        #[Groups(['create', 'update'])]
        public ?array $images = [],
        #[Groups(['create', 'update'])]
        public ?array $videos = [],
        #[Groups(['create', 'update'])]
        public ?array $address = [],
        #[Groups(['update'])]
        public ?int $views = 0,
        #[Groups(['create', 'update'])]
        public ?int $status = 0,
        #[Groups(['create', 'update'])]
        public ?array $priceOptions = [],
        #[Groups(['create', 'update'])]
        public ?array $details = [],
        #[Groups(['create', 'update'])]
        public ?array $fuelType = [],
        #[Groups(['create', 'update'])]
        public ?float $engineSize = 0,
        #[Groups(['create', 'update'])]
        public ?string $engineType = null,
        #[Groups(['create', 'update'])]
        public ?string $transmission = null,
        #[Groups(['create', 'update'])]
        public ?string $bodyType = null,
        #[Groups(['create', 'update'])]
        public ?int $manufacturingYear = null,
        #[Groups(['create', 'update'])]
        public ?string $color = null,
        #[Groups(['create', 'update'])]
        public ?string $state = null,
        #[Groups(['create', 'update'])]
        public ?int $drivenKm = null,
        #[Groups(['create', 'update'])]
        #[Assert\Choice(choices: CurrencyRate::CURRENCY_TYPES, groups: ['create', 'update'])]
        public ?string $currency = CurrencyRate::UZS,
    ) {}
}
