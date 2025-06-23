<?php

declare(strict_types=1);

namespace App\Dto\Onboarding;

use App\Entity\Onboarding;
use OpenApi\Attributes as OA;

final readonly class OnboardingDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        #[OA\Property(type: 'object', example: ['uz' => 'nomlanishi', 'ru' => 'название', 'uzc' => 'номланиши'])]
        public ?array $title = null,
        #[OA\Property(type: 'string', format: 'uri', example: 'https://via.placeholder.com/150')]
        public ?string $image = null,
        #[OA\Property(
            type: 'object',
            example: [
                'uz' => 'Lorem ipsum dolor sit amet.',
                'ru' => 'Lorem ipsum dolor sit amet.',
                'uzc' => 'Lorem ipsum dolor sit amet.',
            ]
        )]
        public ?array $description = null,
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $order = null,
        #[OA\Property(type: 'boolean', example: false)]
        public ?bool $isActive = null,
    ) {
    }

    public static function fromEntity(?Onboarding $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                title: $entity->getTitle(),
                image: $entity->getImage(),
                description: $entity->getDescription(),
                order: $entity->getOrder(),
                isActive: $entity->getIsActive(),
            )
            : null;
    }

    public static function fromEntities(?array $entities): ?array
    {
        return $entities
            ? \array_map(
                fn (Onboarding $entity) => self::fromEntity($entity),
                $entities
            )
            : null;
    }
}
