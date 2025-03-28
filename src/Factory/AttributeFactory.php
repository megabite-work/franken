<?php

namespace App\Factory;

use App\Entity\Attribute;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Attribute>
 */
final class AttributeFactory extends PersistentProxyObjectFactory
{
    public function __construct()
    {
    }

    public static function class(): string
    {
        return Attribute::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'createdAt' => self::faker()->dateTime(),
            'deletedAt' => self::faker()->dateTime(),
            'hasComment' => self::faker()->boolean(),
            'hasOther' => self::faker()->boolean(),
            'isMultipleSelect' => self::faker()->boolean(),
            'key' => self::faker()->text(255),
            'order' => self::faker()->randomNumber(),
            'title' => null, // TODO add JSON_UNICODE type manually
            'type' => self::faker()->text(255),
            'updatedAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Attribute $attribute): void {})
        ;
    }
}
