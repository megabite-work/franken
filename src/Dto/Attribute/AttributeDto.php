<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Dto\AttributeValue\AttributeValueDto;
use App\Dto\Category\CategoryDto;
use App\Entity\Attribute;

final readonly class AttributeDto
{
    public function __construct(
        public int $id = 1,
        public array $title = ['uz' => 'attribut', 'ru' => 'атрибут', 'en' => 'attribute'],
        public ?string $key = 'unique-key',
        public ?string $type = 'text',
        public ?int $order = 1,
        public bool $hasOther = false,
        public bool $hasComment = false,
        public bool $isMultipleSelect = false,
        public ?array $attributeValues = [],
        public ?array $categories = [],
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
                categories: CategoryDto::fromEntities($entity->getCategories()->toArray()),
            )
            : null;
    }

    public static function fromEntityWithAttributeValues(?Attribute $entity): ?static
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

    public static function fromEntityWithCategories(?Attribute $entity): ?static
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
                categories: CategoryDto::fromEntities($entity->getCategories()->toArray()),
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
