<?php

declare(strict_types=1);

namespace App\Dto\ServiceRequest;

use App\Dto\Staff\StaffDto;
use App\Dto\User\UserDto;
use App\Entity\ServiceRequest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class ServiceRequestDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: 'T5435872')]
        public ?string $slug,
        #[OA\Property(type: 'string', example: 'Toshkent shaxar, Shayhontoxur tumani, Chaman ko’chasi 33/7 uy')]
        public ?string $object,
        #[OA\Property(type: 'object', ref: new Model(type: UserDto::class))]
        public ?object $user,
        #[OA\Property(type: 'object', ref: new Model(type: UserDto::class))]
        public ?object $moderator,
        #[OA\Property(type: 'array', items: new OA\Items(ref: new Model(type: ServiceRequestItemDto::class)))]
        public ?array $items,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
    ) {}

    public static function fromEntity(?ServiceRequest $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                slug: $entity->getSlug(),
                object: $entity->getObject(),
                user: UserDto::forShowContact($entity->getUser()),
                moderator: StaffDto::forAnnouncement($entity->getModerator()),
                items: ServiceRequestItemDto::fromCollection($entity->getItems()),
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }
}
