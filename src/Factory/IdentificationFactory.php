<?php

namespace App\Factory;

use App\Entity\Identification;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Identification>
 */
final class IdentificationFactory extends PersistentProxyObjectFactory
{
    public function __construct()
    {
    }

    public static function class(): string
    {
        return Identification::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'requestId' => self::faker()->uuid(),
            'ip' => self::faker()->ipv4(),
            'authorizationCode' => self::faker()->uuid(),
            'userData' => [
                'profile' => [
                    'firstName' => self::faker()->firstName(),
                    'middleName' => self::faker()->firstNameMale(),
                    'lastName' => self::faker()->lastName(),
                    'pinfl' => self::faker()->randomNumber(7, true).self::faker()->randomNumber(7, true),
                    'sdkHash' => self::faker()->uuid(),
                    'gender' => self::faker()->randomElement(['1', '2']),
                    'birthDate' => self::faker()->date('d.m.Y', '-25 years'),
                ],
                'document' => [
                    'passData' => 'AD'.self::faker()->randomNumber(7, true),
                    'issuedBy' => self::faker()->company(),
                    'issuedDate' => self::faker()->date('d.m.Y'),
                ],
                'address' => [
                    'permanentAddress' => self::faker()->address(),
                ],
            ],
            'expiredAt' => self::faker()->unixTime(),
            'createdAt' => new \DateTime('2025-01-01 00:00:00'),
            'updatedAt' => new \DateTime('2025-01-01 00:00:00'),
        ];
    }

    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Identification $identification): void {})
        ;
    }
}
