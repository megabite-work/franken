<?php

declare(strict_types=1);

namespace App\Dto\Mobile\V1\DeviceToken;

use App\Entity\DeviceToken;

final class GetDeviceTokenDto
{
    public function __construct(
        public int $id,
        public ?string $token,
        public ?string $platform,
        public ?string $language,
        public ?int $view,
        public ?int $post,
        public ?string $createdAt,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            token: $data['token'] ?? null,
            platform: $data['platform'] ?? null,
            language: $data['language'] ?? null,
            view: $data['view'] ?? null,
            post: $data['post'] ?? null,
            createdAt: $data['created_at'] ?? null,
        );
    }
}
