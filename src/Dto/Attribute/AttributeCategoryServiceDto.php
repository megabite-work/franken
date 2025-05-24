<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Dto\Attribute\AttributeDto;
use App\Entity\AttributeCategoryService;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class AttributeCategoryServiceDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'object', ref: new Model(type: AttributeDto::class))]
        public ?object $attribute,
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $position,
        #[OA\Property(type: 'string', example: AttributeCategoryService::TYPE_MAIN)]
        public ?string $type,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive,
    ) {}

    public static function fromEntity(?AttributeCategoryService $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                attribute: AttributeDto::fromEntityFull($entity->getAttribute()),
                position: $entity->getPosition(),
                type: $entity->getType(),
                isActive: $entity->isActive()
            )
            : null;
    }
}
