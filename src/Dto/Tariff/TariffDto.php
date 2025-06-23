<?php

declare(strict_types=1);

namespace App\Dto\Tariff;

use App\Entity\Tariff;
use OpenApi\Attributes as OA;

final readonly class TariffDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'object', example: ['uz' => 'Tarif', 'ru' => 'Тариф', 'uzc' => 'Тариф'])]
        public ?array $title,
        #[OA\Property(type: 'integer', example: 125)]
        public ?int $limit,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $price,
        #[OA\Property(type: 'float', example: 10)]
        public ?float $sale,
        #[OA\Property(type: 'string', example: Tariff::MONTHLY)]
        public ?string $billingCycle,
        #[OA\Property(type: 'string', example: Tariff::TYPE_POST)]
        public ?string $type,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeImmutable $expiresAt,
    ) {
    }

    public static function fromEntity(?Tariff $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                limit: $entity->getLimit(),
                price: $entity->getPrice(),
                sale: $entity->getSale(),
                billingCycle: $entity->getBillingCycle(),
                type: $entity->getType(),
                expiresAt: $entity->getExpiresAt(),
                isActive: $entity->getIsActive(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn (Tariff $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
