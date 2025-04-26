<?php

declare(strict_types=1);

namespace App\Dto\CurrencyRate;

use App\Entity\CurrencyRate;

final readonly class CurrencyRateDto
{
    public function __construct(
        public int $id = 1,
        public array $title = ['uz' => 'nomlanishi', 'ru' => 'название', 'uzc' => 'title'],
        public ?string $code = CurrencyRate::USD,
        public ?float $rate = 12897.25,
        public ?string $date = '10.04.2025',
    ) {}

    public static function fromEntity(?CurrencyRate $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                code: $entity->getCode(),
                rate: $entity->getRate(),
                date: $entity->getDate(),
            )
            : null;
    }
}
