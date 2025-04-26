<?php

declare(strict_types=1);

namespace App\Dto\UserDevice;

use App\Entity\UserDevice;


final readonly class UserDeviceDto
{
    public function __construct(
        public int $id,
        public string $deviceToken,
        public string $deviceType,
        public ?int $bonus = null,
        public ?string $lang = null,
        public \DateTimeInterface|string $createdAt = '2025-01-01 00:00:00',
        public \DateTimeInterface|string $lastActiveAt = '2025-01-01 00:00:00',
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
