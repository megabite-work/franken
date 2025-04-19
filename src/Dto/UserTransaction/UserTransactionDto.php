<?php

declare(strict_types=1);

namespace App\Dto\UserTransaction;

use App\Dto\User\UserDto;
use App\Entity\UserTransaction;


final readonly class UserTransactionDto
{
    public function __construct(
        public ?int $id = 1,
        public ?string $type = 'input',
        public ?array $typeName = ['uz' => 'Kirim', 'ru' => 'Пополнение', 'uzc' => 'Replenishment'],
        public ?string $why = 'card',
        public ?array $whyName = ['uz' => 'Karta orqali', 'ru' => 'По карте', 'uzc' => 'By card'],
        public ?float $amount = 10000,
        public ?int $source = 1,
        public ?string $sourceUrl = "/api/v1/services/1",
        public ?string $status = 'success',
        public ?array $statusName = ['uz' => 'Muvaffaqiyatli', 'ru' => 'Успешно', 'uzc' => 'Successful'],
        public ?object $user = null,
        public \DateTimeInterface|string $createdAt = '2025-01-01 00:00:00',
    ) {}

    public static function fromEntity(?UserTransaction $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                type: $entity->getType(),
                typeName: $entity->getTypeName(),
                why: $entity->getWhy(),
                whyName: $entity->getWhyName(),
                amount: $entity->getAmount(),
                source: $entity->getSource(),
                sourceUrl: $entity->getSourceUrl(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }

    public static function fromEntityFull(?UserTransaction $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                type: $entity->getType(),
                typeName: $entity->getTypeName(),
                why: $entity->getWhy(),
                whyName: $entity->getWhyName(),
                amount: $entity->getAmount(),
                source: $entity->getSource(),
                sourceUrl: $entity->getSourceUrl(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                createdAt: $entity->getCreatedAt(),
                user: UserDto::fromEntity($entity->getUser()),
            )
            : null;
    }

    public static function fromEntities(?array $entities): ?array
    {
        return $entities
            ? \array_map(
                fn(UserTransaction $entity) => self::fromEntity($entity),
                $entities
            )
            : null;
    }
}
