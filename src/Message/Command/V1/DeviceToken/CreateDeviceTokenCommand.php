<?php

declare(strict_types=1);

namespace App\Message\Command\V1\DeviceToken;

use App\Dto\Mobile\V1\DeviceToken\CreateDeviceTokenDto;
use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage]
final class CreateDeviceTokenCommand
{
    public function __construct(
        public readonly string $token,
        public readonly string $platform,
        public readonly string $language,
    ) {}

    public static function fromDto(CreateDeviceTokenDto $dto): CreateDeviceTokenCommand
    {
        return new self(
            $dto->token,
            $dto->platform,
            $dto->language,
        );
    }
}
