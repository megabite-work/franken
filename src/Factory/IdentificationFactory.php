<?php

namespace App\Factory;

use App\Entity\Identification;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Identification>
 */
final class IdentificationFactory extends PersistentProxyObjectFactory
{
    public function __construct() {}

    public static function class(): string
    {
        return Identification::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'requestId' => self::faker()->uuid(),
            'authorizationCode' => self::faker()->text(64),
            'expiredAt' => self::faker()->randomNumber(),
            'identifier' => '40510986940059',
            'identifierCode' => self::faker()->text(64),
            'ip' => self::faker()->ipv4(),
            'userData' => [
                'profile' => [
                    'firstName' => 'JAHONGIR',
                    'middleName' => 'KARIMJONOVICH',
                    'lastName' => 'NORQULOV',
                    'pinfl' => '40510986940059',
                    'sdkHash' => self::faker()->text(64),
                    'gender' => '1',
                    'birthDate' => '15.03.2000',
                ]
            ],
            'createdAt' => self::faker()->dateTime(),
            'updatedAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Identification $identification): void {})
        ;
    }
}
