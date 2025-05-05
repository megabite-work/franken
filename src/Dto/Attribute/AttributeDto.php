<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Dto\AttributeValue\AttributeValueDto;
use App\Entity\Attribute;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class AttributeDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        #[OA\Property(type: 'object', example: ['uz' => 'attribut', 'ru' => 'атрибут', 'uzc' => 'атрибут'])]
        public ?array $title = null,
        #[OA\Property(type: 'string', example: 'key_1')]
        public ?string $key = 'unique-key',
        #[OA\Property(type: 'string', example: Attribute::TYPE_TEXT)]
        public ?string $type = null,
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $order = null,
        #[OA\Property(type: 'boolean', example: false)]
        public ?bool $hasOther = null,
        #[OA\Property(type: 'boolean', example: false)]
        public ?bool $hasComment = false,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isMultipleSelect = false,
        #[OA\Property(type: 'array', items: new OA\Items(ref: new Model(type: AttributeValueDto::class)))]
        public ?array $attributeValues = null,
    ) {}

    public static function fromEntityFull(?Attribute $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                key: $entity->getKey(),
                type: $entity->getType(),
                order: $entity->getOrder(),
                hasOther: $entity->getHasOther(),
                hasComment: $entity->getHasComment(),
                isMultipleSelect: $entity->getIsMultipleSelect(),
                attributeValues: AttributeValueDto::fromEntities($entity->getAttributeValues()->toArray()),
            )
            : null;
    }

    public static function fromEntity(?Attribute $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                key: $entity->getKey(),
                type: $entity->getType(),
                order: $entity->getOrder(),
                hasOther: $entity->getHasOther(),
                hasComment: $entity->getHasComment(),
                isMultipleSelect: $entity->getIsMultipleSelect(),
            )
            : null;
    }
}
