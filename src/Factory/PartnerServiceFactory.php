<?php

namespace App\Factory;

use App\Entity\PartnerService;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class PartnerServiceFactory extends PersistentProxyObjectFactory
{
    public static function class(): string
    {
        return PartnerService::class;
    }

    protected function defaults(): array
    {
        return [
            'partner' => null,
            'service' => null,
            'price' => self::faker()->randomFloat(2, 0, 1000),
            'priceOption' => self::faker()->title(),
            'createdAt' => self::faker()->dateTime(),
            'updatedAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this;
    }
}
