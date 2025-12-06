<?php

declare(strict_types=1);

namespace App\Dto\Mobile\V1\Onboarding;

use App\Entity\Onboarding;

final readonly class GetActiveOnboardingDto
{
    public function __construct(
        public int $id,
        public ?string $title,
        public ?string $image,
        public ?string $description,
        public ?int $order,
    ) {}

    public static function fromEntity(?Onboarding $entity): ?self
    {
        return $entity ?
            new self(
                id: $entity?->getId(),
                title: $entity?->getTitle(),
                image: $entity?->getImage(),
                description: $entity?->getDescription(),
                order: $entity?->getOrder()
            )
            : null;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            title: $data['title'] ?? null,
            image: $data['image'] ?? null,
            description: $data['description'] ?? null,
            order: isset($data['order']) ? (int) $data['order'] : null,
        );
    }
}
