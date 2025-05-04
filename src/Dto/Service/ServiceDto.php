<?php

declare(strict_types=1);

namespace App\Dto\Service;

use App\Entity\Service;
use OpenApi\Attributes as OA;

final readonly class ServiceDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = 1,
        #[OA\Property(type: 'object', example: ['uz' => 'xizmat', 'ru' => 'сервис', 'uzc' => 'хизмат'])]
        public ?array $title = null,
        #[OA\Property(type: 'string', format: 'uri', example: 'https://via.placeholder.com/150')]
        public ?string $image = null,
        #[OA\Property(type: 'object', example: ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'])]
        public ?array $description = null,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $price = null,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isMain = false,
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
