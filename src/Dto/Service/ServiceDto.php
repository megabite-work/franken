<?php

declare(strict_types=1);

namespace App\Dto\Service;

use App\Entity\Service;

final readonly class ServiceDto
{
    public function __construct(
        public int $id = 1,
        public array $title = ['uz' => 'xizmat', 'ru' => 'сервис', 'uzc' => 'service'],
        public ?string $image = 'https://via.placeholder.com/150',
        public ?array $description = ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
        public ?float $price = 10000,
        public bool $isMain = false,
        public bool $isActive = false,
    ) {}

    public static function fromEntity(?Service $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                image: $entity->getImage(),
                description: $entity->getDescription(),
                price: $entity->getPrice(),
                isMain: $entity->getIsMain(),
                isActive: $entity->getIsActive(),
            )
            : null;
    }

    public static function fromEntities(?array $entities): ?array
    {
        return $entities
            ? \array_map(
                fn(Service $entity) => self::fromEntity($entity),
                $entities
            )
            : null;
    }
}
