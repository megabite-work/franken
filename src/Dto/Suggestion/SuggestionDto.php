<?php

declare(strict_types=1);

namespace App\Dto\Suggestion;

use App\Dto\User\UserDto;
use App\Entity\Suggestion;
use Doctrine\Common\Collections\Collection;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class SuggestionDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: 'Xizmat qimmatlik qildi')]
        public ?string $message,
        #[OA\Property(type: 'string', example: '+998901234567')]
        public ?string $phone,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
        #[OA\Property(type: 'object', ref: new Model(type: UserDto::class))]
        public ?object $user,
    ) {
    }

    public static function fromEntity(?Suggestion $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                message: $entity->getMessage(),
                phone: $entity->getPhone(),
                createdAt: $entity->getCreatedAt(),
                user: UserDto::fromEntity($entity->getUser()),
            )
            : null;
    }

    public static function fromCollection(Collection $items): array
    {
        return $items->map(fn (Suggestion $item) => SuggestionDto::fromEntity($item))->toArray();
    }
}
