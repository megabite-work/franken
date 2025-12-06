<?php

declare(strict_types=1);

namespace App\Factory;

use App\Entity\DeviceToken;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

final class DeviceTokenFactory extends PersistentObjectFactory
{
    public function __construct() {}

    public static function class(): string
    {
        return DeviceToken::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'userId' => null,
            'token' => bin2hex(random_bytes(16)),
            'language' => self::faker()->randomElement(DeviceToken::LANGUAGES),
            'platform' => self::faker()->randomElement(DeviceToken::PLATFORMS),
            'createdAt' => new \DateTimeImmutable(),
            'updatedAt' => new \DateTimeImmutable(),
        ];
    }

    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(DeviceToken $deviceToken): void {})
        ;
    }
}
