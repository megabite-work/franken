<?php

declare(strict_types=1);

namespace App\Dto\Banner;

use App\Entity\Banner;
use OpenApi\Attributes as OA;

final readonly class BannerDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = 1,
        #[OA\Property(type: 'string', example: 'title')]
        public ?string $title = null,
        #[OA\Property(type: 'string', format: 'uri', example: 'https://via.placeholder.com/150')]
        public ?string $image = null,
        #[OA\Property(type: 'string', format: 'uri', example: 'https://example.com')]
        public ?string $link = null,
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $sort = null,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive = null,
        #[OA\Property(type: 'string', format: 'date-time', example: '2023-10-01 12:00:00')]
        public ?\DateTimeInterface $createdAt = null,
    ) {
    }

    public static function fromEntity(?Banner $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                image: $entity->getImage(),
                link: $entity->getLink(),
                sort: $entity->getSort(),
                isActive: $entity->isActive(),
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }

    public static function fromEntities(?array $entities): ?array
    {
        return $entities
            ? \array_map(
                fn (Banner $entity) => self::fromEntity($entity),
                $entities
            )
            : null;
    }
}
