<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Entity\AttributeCategoryDealType;

final readonly class AttributeCategoryDealTypeForAdminDashboardDto
{
    public function __construct(
        public ?int $id,
        public ?string $nameUz,
        public ?string $values,
        public ?string $viewType,
        public ?bool $hasOther,
        public ?bool $isMultipleSelect,
        public ?int $position,
        public ?string $type,
        public ?bool $isActive,
    ) {}

    public static function fromEntity(?AttributeCategoryDealType $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getAttributeId(),
                nameUz: $entity->getAttributeNameUz(),
                values: $entity->getAttributeValuesImplodedTitlesUz(),
                position: $entity->getPosition(),
                isActive: $entity->isActive(),
                hasOther: $entity->getAttribute()->getHasOther(),
                viewType: $entity->getType(),
                isMultipleSelect: $entity->getAttribute()->getIsMultipleSelect(),
                type: $entity->getTypeName(),
            )
            : null;
    }
}
