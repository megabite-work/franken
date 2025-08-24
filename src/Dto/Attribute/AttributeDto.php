<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Entity\Attribute;
use OpenApi\Attributes as OA;

final readonly class AttributeDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'object', example: ['uz' => 'attribut', 'ru' => 'атрибут', 'uzc' => 'атрибут'])]
        public ?array $title,
        #[OA\Property(type: 'string', example: 'key_1')]
        public ?string $key
    ) {}

    public static function fromEntity(?Attribute $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                key: $entity->getKey(),
            )
            : null;
    }
}
