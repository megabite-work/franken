<?php

declare(strict_types=1);

namespace App\Dto\Bonus;

use App\Entity\Bonus;
use App\Enum\UserDefaultCount;
use OpenApi\Attributes as OA;

final readonly class BonusDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: 'bonus')]
        public ?string $title,
        #[OA\Property(type: 'string', enum: UserDefaultCount::class)]
        public ?UserDefaultCount $key,
        #[OA\Property(type: 'string', example: 'value')]
        public ?string $value,
    ) {}

    public static function fromEntity(?Bonus $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                key: $entity->getKey(),
                value: $entity->getValue(),
            )
            : null;
    }
}
