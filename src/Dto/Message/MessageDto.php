<?php

declare(strict_types=1);

namespace App\Dto\Message;

use App\Entity\Message;
use OpenApi\Attributes as OA;

final readonly class MessageDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: 'Premium')]
        public ?string $title,
        #[OA\Property(type: 'string', format: 'uri', example: 'https://via.placeholder.com/150')]
        public ?string $image,
        #[OA\Property(type: 'string', example: 'Lorem ipsum dolor sit amet.')]
        public ?string $body,
        #[OA\Property(type: 'boolean', example: false)]
        public ?bool $isPublished,
        #[OA\Property(type: 'integer', example: 10)]
        public ?int $deviceCount,
        #[OA\Property(type: 'integer', example: 5)]
        public ?int $clickCount,
        #[OA\Property(type: 'string', example: '50%')]
        public ?string $percentage,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
    ) {
    }

    public static function fromEntity(?Message $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                image: $entity->getImage(),
                body: $entity->getBody(),
                isPublished: $entity->getIsPublished(),
                deviceCount: $entity->getDeviceCount(),
                clickCount: $entity->getClickCount(),
                percentage: $entity->getPercentage(),
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn (Message $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
