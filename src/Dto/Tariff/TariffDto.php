<?php

declare(strict_types=1);

namespace App\Dto\Tariff;

use App\Entity\Tariff;
use OpenApi\Attributes as OA;

final readonly class TariffDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        #[OA\Property(type: 'string', example: 'Premium')]
        public ?string $title = null,
        #[OA\Property(type: 'integer', example: 125)]
        public ?int $limit = null,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $price = null,
        #[OA\Property(type: 'float', example: 10)]
        public ?float $sale = null,
        #[OA\Property(type: 'string', example: Tariff::MONTHLY)]
        public ?string $billingCycle = null,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive = null,
        #[OA\Property(type: 'datetime', example: '2025-01-01 00:00:00')]
        public ?\DateTimeImmutable $expiresAt = null,
    ) {}

    public static function fromEntityFull(?Tariff $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                limit: $entity->getLimit(),
                price: $entity->getPrice(),
                sale: $entity->getSale(),
                billingCycle: $entity->getBillingCycle(),
                expiresAt: $entity->getExpiresAt(),
                isActive: $entity->getIsActive(),
            )
            : null;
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
                expiresAt: $entity->getExpiresAt(),
                isActive: $entity->getIsActive(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn(Tariff $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
