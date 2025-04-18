<?php

declare(strict_types=1);

namespace App\Dto\Location;

use App\Entity\Location;
use OpenApi\Attributes as OA;

final readonly class LocationDto
{
    public function __construct(
        #[OA\Parameter(type: 'integer', example: 2)]
        public ?int $id = null,
        #[OA\Parameter(type: 'object', example: ['uz' => 'nomi', 'ru' => 'название', 'uzc' => 'номи'])]
        public ?array $title = null,
        #[OA\Parameter(type: 'string', example: "11")]
        public ?string $code = null,
        #[OA\Parameter(type: 'boolean', example: true)]
        public ?bool $isActive = null,
        #[OA\Parameter(type: 'object', example: ['id' => 1, 'name' => ['uz' => 'nomi', 'ru' => 'название', 'uzc' => 'номи']])]
        public ?object $parent = null,
        #[OA\Parameter(type: 'array', items: new OA\Items(type: 'object'), example: [['id' => 3, 'name' => ['uz' => 'nomi', 'ru' => 'название', 'uzc' => 'номи']]])]
        public ?array $children = null,
    ) {}

    public static function fromEntityWithParent(?Location $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                code: $entity->getCode(),
                isActive: $entity->getIsActive(),
                parent: LocationDto::fromEntity($entity->getParent()),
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
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn(Location $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
