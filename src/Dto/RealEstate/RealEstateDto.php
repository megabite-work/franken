<?php

declare(strict_types=1);

namespace App\Dto\RealEstate;

use App\Entity\RealEstate;
use OpenApi\Attributes as OA;

final readonly class RealEstateDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $categoryId,
        #[OA\Property(type: 'string', example: 'cadastreCode')]
        public ?string $cadastreCode,
        #[OA\Property(type: 'string', example: 'title')]
        public ?string $title,
        #[OA\Property(type: 'object', properties: [
            new OA\Property(property: 'region', type: 'string', example: 'Toshkent shahar'),
            new OA\Property(property: 'district', type: 'string', example: 'Yunusobod tumani'),
            new OA\Property(property: 'street', type: 'string', example: "Yunusobod ko'chasi 45 uy"),
        ])]
        public ?array $address,
        #[OA\Property(type: 'integer', example: 48)]
        public ?int $invCost,
        #[OA\Property(type: 'float', example: 100.8)]
        public ?float $totalArea,
        #[OA\Property(type: 'float', example: 10.8)]
        public ?float $landArea,
        #[OA\Property(type: 'float', example: 110.8)]
        public ?float $extraLandArea,
        #[OA\Property(type: 'float', example: 80)]
        public ?float $percentage,
        #[OA\Property(type: 'boolean', example: false)]
        public ?bool $isActive,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
        #[OA\Property(type: 'float', example: 142)]
        public ?int $leftHour,
        #[OA\Property(type: 'float', example: 240)]
        public ?int $term = 240,
    ) {}

    public static function fromEntity(?RealEstate $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                categoryId: $entity->getCategoryId(),
                cadastreCode: $entity->getCadastreCode(),
                title: $entity->getTitle(),
                address: $entity->getAddress(),
                invCost: $entity->getInvCost(),
                totalArea: $entity->getTotalArea(),
                landArea: $entity->getLandArea(),
                extraLandArea: $entity->getExtraLandArea(),
                percentage: $entity->getPercentage(),
                leftHour: $entity->getleftHour(),
                isActive: $entity->isActive(),
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }

    public static function fromEntities(?array $entities): ?array
    {
        return $entities
            ? \array_map(
                fn(RealEstate $entity) => self::fromEntity($entity),
                $entities,
            )
            : null;
    }
}
