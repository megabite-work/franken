<?php

namespace App\Factory;

use App\Entity\ServiceRequestItem;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class ServiceRequestItemFactory extends PersistentProxyObjectFactory
{
    public static function class(): string
    {
        return ServiceRequestItem::class;
    }

    protected function defaults(): array
    {
        return [
            'service' => null,
            'serviceRequest' => null,
            'status' => self::faker()->randomElement(ServiceRequestItem::STATUSES),
            'price' => null,
            'partner' => null,
            'acceptedAt' => self::faker()->dateTime(),
            'cancelledAt' => null,
            'rejectedAt' => null,
            'startedAt' => null,
            'endedAt' => null,
            'payedAt' => null,
            'createdAt' => self::faker()->dateTime(),
            'updatedAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this;
    }
}