<?php

namespace App\Factory;

use App\Entity\ServiceRequest;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class ServiceRequestFactory extends PersistentProxyObjectFactory
{
    public static function class(): string
    {
        return ServiceRequest::class;
    }

    protected function defaults(): array
    {
        return [
            'slug' => null,
            'object' => null,
            'user' => null,
            'moderator' => null,
            'createdAt' => self::faker()->dateTime(),
            'updatedAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this;
    }
}