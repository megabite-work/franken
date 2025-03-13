<?php

declare(strict_types=1);

namespace App\Dto\User;

use App\Entity\User;

final readonly class UserDto
{
    public function __construct(
        public int $id = 1,
        public ?string $username = 'username',
        public ?string $phone = '+998901234567',
        public ?float $balance = 10000,
        public ?array $realEstates = [],
        public ?array $transports = [],
        public ?array $services = [],
        public ?array $userTransactions = [],
    ) {}

    public static function fromEntityFull(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                username: $entity->getUsername(),
                phone: $entity->getPhone(),
                balance: $entity->getBalance(),
                realEstates: [],
                transports: [],
                services: [],
                userTransactions: [],
            )
            : null;
    }

    public static function fromEntity(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                username: $entity->getUsername(),
                phone: $entity->getPhone(),
                balance: $entity->getBalance(),
            )
            : null;
    }

    public static function fromOperator(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                username: $entity->getUsername(),
            )
            : null;
    }
}
