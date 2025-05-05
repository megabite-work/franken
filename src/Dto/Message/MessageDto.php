<?php

declare(strict_types=1);

namespace App\Dto\Message;

use App\Entity\Message;
use OpenApi\Attributes as OA;

final readonly class MessageDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        #[OA\Property(type: 'string', example: 'Premium')]
        public ?string $title = null,
        #[OA\Property(type: 'string', format: 'uri', example: 'https://via.placeholder.com/150')]
        public ?string $image = null,
        #[OA\Property(type: 'string', example: 'Lorem ipsum dolor sit amet.')]
        public ?string $body = null,
        #[OA\Property(type: 'boolean', example: false)]
        public ?bool $isPublished = null,
        #[OA\Property(type: 'datetime', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt = null,
    ) {}

    public static function fromEntityFull(?Message $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                image: $entity->getImage(),
                body: $entity->getBody(),
                isPublished: $entity->getIsPublished(),
                createdAt: $entity->getCreatedAt(),
            )
            : null;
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
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn(Message $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
