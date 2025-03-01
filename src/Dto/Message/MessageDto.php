<?php

declare(strict_types=1);

namespace App\Dto\Message;

use App\Entity\Message;

final readonly class MessageDto
{
    public function __construct(
        public int $id = 1,
        public ?string $title = 'Premium',
        public ?string $image = 'https://via.placeholder.com/150',
        public ?string $body = 'Lorem ipsum dolor sit amet.',
        public ?bool $isPublished = false,
        public \DateTimeInterface|string $createdAt = '2025-01-01 00:00:00',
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
