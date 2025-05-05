<?php

declare(strict_types=1);

namespace App\Dto\UserDevice;

use App\Entity\User;
use App\Entity\UserDevice;
use OpenApi\Attributes as OA;

final readonly class UserDeviceDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        #[OA\Property(type: 'string', example: 'deviceToken')]
        public ?string $deviceToken = null,
        #[OA\Property(type: 'string', example: 'ios')]
        public ?string $deviceType = null,
        #[OA\Property(type: 'integer', example: 3, nullable: true)]
        public ?int $bonus = null,
        #[OA\Property(type: 'string', example: User::LANGUAGE_UZBEK_LATIN, nullable: true)]
        public ?string $lang = null,
        #[OA\Property(type: 'datetime', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt = null,
        #[OA\Property(type: 'datetime', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $lastActiveAt = null,
    ) {}

    public static function fromEntity(?UserDevice $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                deviceToken: $entity->getDeviceToken(),
                deviceType: $entity->getDeviceType(),
                bonus: $entity->getBonus(),
                lang: $entity->getLang(),
                createdAt: $entity->getCreatedAt(),
                lastActiveAt: $entity->getLastActiveAt()
            )
            : null;
    }
}
