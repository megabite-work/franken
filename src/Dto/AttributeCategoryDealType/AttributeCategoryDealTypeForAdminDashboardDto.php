<?php

declare(strict_types=1);

namespace App\Dto\AttributeCategoryDealType;

use App\Entity\AttributeCategoryDealType;
use App\Enum\InputType;

final readonly class AttributeCategoryDealTypeForAdminDashboardDto
{
    public function __construct(
        public ?int $id,
        public ?string $nameUz,
        public ?array $values,
        public ?string $valuesForClient,
        public ?string $viewType,
        public ?string $viewTypeName,
        public ?int $position,
        public ?InputType $type,
        public ?bool $hasOtherField,
        public ?bool $isActive,
        public ?bool $isRequired,
    ) {}

    public static function fromEntity(?AttributeCategoryDealType $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                nameUz: $entity->getAttributeNameUz(),
                values: $entity->getValues(),
                valuesForClient: $entity->getValuesForDashboard(),
                position: $entity->getPosition(),
                viewType: $entity->getViewType(),
                viewTypeName: $entity->getViewTypeName(),
                type: $entity->getType(),
                hasOtherField: $entity->hasOtherField(),
                isActive: $entity->isActive(),
                isRequired: $entity->isRequired(),
            )
            : null;
    }
}
