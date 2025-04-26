<?php

declare(strict_types=1);

namespace App\Dto\RealEstate;

use App\Entity\RealEstate;
use OpenApi\Attributes as OA;

final readonly class RealEstateDto
{
    public function __construct(
        public int $id = 1,
        public ?string $cadastreCode = null,
        public ?string $title = null,
        #[OA\Property(type: 'object', properties: [
            new OA\Property(property: 'region', type: 'string', example: 'Toshkent shahar'),
            new OA\Property(property: 'district', type: 'string', example: 'Yunusobod tumani'),
            new OA\Property(property: 'street', type: 'string', example: "Yunusobod ko'chasi 45 uy"),
        ])]
        public ?array $address = null,
        public ?int $invCost = null,
        public ?float $totalArea = null,
        public ?float $landArea = null,
        public ?float $extraLandArea = null,
        public ?float $percentage = null,
        public ?\DateTimeInterface $createdAt = null,
        public ?bool $isActive = null,
    ) {}

    public static function fromEntity(?RealEstate $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                cadastreCode: $entity->getCadastreCode(),
                title: $entity->getTitle(),
                address: $entity->getAddress(),
                invCost: $entity->getInvCost(),
                totalArea: $entity->getTotalArea(),
                landArea: $entity->getLandArea(),
                extraLandArea: $entity->getExtraLandArea(),
                percentage: $entity->getPercentage(),
                createdAt: $entity->getCreatedAt(),
                isActive: $entity->isActive(),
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
