<?php

declare(strict_types=1);

namespace App\Dto\Tariff;

use App\Entity\Tariff;

final readonly class TariffDto
{
    public function __construct(
        public int $id = 1,
        public string $title = 'Premium',
        public ?int $limit = 1000,
        public ?float $price = 1000,
        public ?float $sale = 0,
        public ?string $billingCycle = Tariff::MONTHLY,
        public ?\DateTimeImmutable $expiresAt = null,
        public ?bool $isActive = true,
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
