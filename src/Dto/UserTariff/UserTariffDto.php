<?php

declare(strict_types=1);

namespace App\Dto\UserTariff;

use App\Dto\Tariff\TariffDto;
use App\Dto\User\UserDto;
use App\Entity\UserTariff;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class UserTariffDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'object', ref: new Model(type: TariffDto::class))]
        public ?object $tariff,
        #[OA\Property(type: 'integer', example: 255)]
        public ?int $used,
        #[OA\Property(type: 'integer', example: 21)]
        public ?int $dailyUsed,
        #[OA\Property(type: 'integer', example: 600)]
        public ?int $limit,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeImmutable $startedAt,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeImmutable $expiresAt,
    ) {}

    public static function fromEntity(?UserTariff $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                tariff: TariffDto::fromEntity($entity->getTariff()),
                used: $entity->getUsed(),
                dailyUsed: $entity->getDailyUsed(),
                limit: $entity->getLimit(),
                startedAt: $entity->getStartedAt(),
                expiresAt: $entity->getExpiresAt(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn(UserTariff $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
