<?php

declare(strict_types=1);

namespace App\Dto\CurrencyRate;

use App\Entity\CurrencyRate;
use OpenApi\Attributes as OA;

final readonly class CurrencyRateDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        #[OA\Property(type: 'object', example: ['uz' => 'nomlanishi', 'ru' => 'название', 'uzc' => 'title'])]
        public ?array $title = null,
        #[OA\Property(type: 'string', example: CurrencyRate::USD)]
        public ?string $code = null,
        #[OA\Property(type: 'float', example: 12897.25)]
        public ?float $rate = null,
        #[OA\Property(type: 'string', example: '10.04.2025')]
        public ?string $date = null,
    ) {
    }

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
