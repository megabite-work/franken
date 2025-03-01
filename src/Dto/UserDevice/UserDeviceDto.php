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
        public \DateTimeInterface|string $createdAt = '2025-01-01 00:00:00',
        public \DateTimeInterface|string $lastActiveAt = '2025-01-01 00:00:00',
    ) {}

    public static function fromEntity(?UserDevice $entity): ?static
    {
        return $entity
            ? new static(
                $entity->getId(),
                $entity->getDeviceToken(),
                $entity->getDeviceType(),
                $entity->getCreatedAt(),
                $entity->getLastActiveAt()
            )
            : null;
    }
}
