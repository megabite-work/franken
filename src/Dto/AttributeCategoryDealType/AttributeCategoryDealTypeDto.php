<?php

declare(strict_types=1);

namespace App\Dto\AttributeCategoryDealType;

use App\Entity\AttributeCategoryDealType;
use App\Enum\DealType;
use App\Enum\InputType;
use OpenApi\Attributes as OA;

final readonly class AttributeCategoryDealTypeDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'object', example: ["uz" => "Nomi", "ru" => "Название", "uzc" => "Номи"])]
        public ?array $title,
        #[OA\Property(type: 'string', example: 'equipment')]
        public ?string $key,
        #[OA\Property(type: 'string', enum: DealType::class)]
        public ?DealType $dealType,
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $position,
        #[OA\Property(type: 'string', enum: InputType::class)]
        public ?InputType $type,
        #[OA\Property(type: 'string', example: AttributeCategoryDealType::VIEW_TYPE_MAIN)]
        public ?string $viewType,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isRequired,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $hasOtherField,
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['qiymat', "значение", "қиймат"])]
        public ?array $values,
    ) {}

    public static function fromEntity(?AttributeCategoryDealType $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                key: $entity->getKey(),
                dealType: $entity->getDealType(),
                position: $entity->getPosition(),
                type: $entity->getType(),
                viewType: $entity->getViewType(),
                isActive: $entity->isActive(),
                isRequired: $entity->isRequired(),
                hasOtherField: $entity->hasOtherField(),
                values: $entity->getValuesForClient(),
            )
            : null;
    }
}
