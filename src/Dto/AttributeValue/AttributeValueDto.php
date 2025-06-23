<?php

declare(strict_types=1);

namespace App\Dto\AttributeValue;

use App\Dto\Attribute\AttributeDto;
use App\Entity\AttributeValue;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class AttributeValueDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        #[OA\Property(type: 'object', example: ['uz' => 'qiymat', 'ru' => 'значение', 'uzc' => 'attribute-value'])]
        public ?array $title = null,
        #[OA\Property(type: 'object', ref: new Model(type: AttributeDto::class))]
        public ?object $attribute = null,
    ) {
    }

    public static function fromEntityFull(?AttributeValue $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                attribute: AttributeDto::fromEntity($entity->getAttribute()),
            )
            : null;
    }

    public static function fromEntity(?AttributeValue $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn (AttributeValue $entity) => static::fromEntity($entity),
            $entities
        );
    }
}
