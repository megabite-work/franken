<?php

declare(strict_types=1);

namespace App\Dto\Onboarding;

use App\Entity\Onboarding;

final readonly class OnboardingDto
{
    public function __construct(
        public int $id = 1,
        public array $title = ['uz' => 'nomlanishi', 'ru' => 'название', 'uzc' => 'номланиши'],
        public ?string $image = 'https://via.placeholder.com/150',
        public ?array $description = ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
        public ?int $order = 1,
        public bool $isActive = false,
    ) {}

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
                fn(Onboarding $entity) => self::fromEntity($entity),
                $entities
            )
            : null;
    }
}
