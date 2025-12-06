<?php

declare(strict_types=1);

namespace App\Dto\Mobile\V1\DeviceToken;

use App\Entity\DeviceToken;

final class CreateDeviceTokenResultDto
{
    public function __construct(
        public int $id,
        public string $token,
        public string $platform,
        public string $language,
        public \DateTimeInterface $createdAt,
    ) {}

    public static function fromEntity(DeviceToken $deviceToken): self
    {
        return new self(
            id: $deviceToken->getId(),
            token: $deviceToken->getToken(),
            platform: $deviceToken->getPlatform(),
            language: $deviceToken->getLanguage(),
            createdAt: $deviceToken->getCreatedAt(),
        );
    }
}
