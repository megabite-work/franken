<?php

declare(strict_types=1);

namespace App\Dto\UserDevice;

use App\Entity\UserDevice;
use App\Enum\UserLanguage;
use OpenApi\Attributes as OA;

final readonly class UserDeviceDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: 'deviceToken')]
        public ?string $deviceToken,
        #[OA\Property(type: 'string', example: 'ios')]
        public ?string $deviceType,
        #[OA\Property(type: 'integer', example: 3, nullable: true)]
        public ?int $bonus,
        #[OA\Property(type: 'string', enum: UserLanguage::class, nullable: true)]
        public ?UserLanguage $lang,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $lastActiveAt,
    ) {
    }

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
