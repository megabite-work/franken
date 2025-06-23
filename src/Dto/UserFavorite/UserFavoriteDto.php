<?php

declare(strict_types=1);

namespace App\Dto\UserFavorite;

use App\Entity\UserFavorite;
use OpenApi\Attributes as OA;

final readonly class UserFavoriteDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: 'Premium')]
        public ?string $title,
        #[OA\Property(type: 'object', example: ['name' => 'Premium', 'price' => '1000'])]
        public ?array $filter,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $autoNotify,
        #[OA\Property(type: 'integer', example: 12)]
        public ?int $recentCount,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
    ) {
    }

    public static function forSearch(?UserFavorite $entity, ?int $recentCount = null): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                filter: $entity->getFilter(),
                isActive: $entity->isActive(),
                autoNotify: $entity->getAutoNotify(),
                recentCount: $recentCount,
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }
}
