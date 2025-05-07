<?php

declare(strict_types=1);

namespace App\Dto\UserTransaction;

use App\Dto\User\UserDto;
use App\Entity\UserTransaction;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class UserTransactionDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: UserTransaction::INPUT)]
        public ?string $type,
        #[OA\Property(type: 'object', example: ['uz' => 'Kirim', 'ru' => 'Пополнение', 'uzc' => 'Replenishment'])]
        public ?array $typeName,
        #[OA\Property(type: 'string', example: UserTransaction::FOR_REAL_ESTATE_ANNOUNCEMENT)]
        public ?string $why,
        #[OA\Property(type: 'object', example: ['uz' => 'Karta orqali', 'ru' => 'По карте', 'uzc' => 'By card'])]
        public ?array $whyName,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $amount,
        #[OA\Property(type: 'ineteger', example: 1)]
        public ?int $source = 1,
        #[OA\Property(type: 'string', example: "/api/v1/services/1")]
        public ?string $sourceUrl,
        #[OA\Property(type: 'string', example: UserTransaction::STATUS_SUCCESS)]
        public ?string $status,
        #[OA\Property(type: 'object', example: ['uz' => 'Muvaffaqiyatli', 'ru' => 'Успешно', 'uzc' => 'Successful'])]
        public ?array $statusName,
        #[OA\Property(type: 'object', ref: new Model(type: UserDto::class))]
        public ?object $user,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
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
                user: null,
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
