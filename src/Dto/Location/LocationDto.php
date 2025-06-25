<?php

declare(strict_types=1);

namespace App\Dto\Location;

use App\Entity\Location;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class LocationDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 2)]
        public ?int $id,
        #[OA\Property(type: 'object', example: ['uz' => 'nomi', 'ru' => 'название', 'uzc' => 'номи'])]
        public ?array $title,
        #[OA\Property(type: 'string', example: '11')]
        public ?string $code,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive,
        #[OA\Property(type: 'object', ref: new Model(type: LocationDto::class))]
        public ?object $parent = null,
        #[OA\Property(type: 'array', items: new OA\Items(ref: new Model(type: LocationDto::class)))]
        public ?array $children = null,
    ) {
    }

    public static function fromEntityWithParent(?Location $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                code: $entity->getCode(),
                isActive: $entity->getIsActive(),
                parent: LocationDto::fromEntity($entity->getParent()),
                children: null,
            )
            : null;
    }

    public static function fromEntityWithChildren(?Location $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                code: $entity->getCode(),
                isActive: $entity->getIsActive(),
                parent: null,
                children: LocationDto::fromEntities($entity->getChildren()->toArray()),
            )
            : null;
    }

    public static function fromEntity(?Location $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                code: $entity->getCode(),
                isActive: $entity->getIsActive(),
                parent: null,
                children: null,
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn (Location $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
