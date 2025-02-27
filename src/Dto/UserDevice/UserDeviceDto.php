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
        public \DateTime $createdAt,
        public \DateTimeImmutable $lastActiveAt,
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
