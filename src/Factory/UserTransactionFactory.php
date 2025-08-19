<?php

namespace App\Factory;

use App\Entity\UserTransaction;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<UserTransaction>
 */
final class UserTransactionFactory extends PersistentProxyObjectFactory
{
    public static function class(): string
    {
        return UserTransaction::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'amount' => self::faker()->randomFloat(0,1000,10000),
            'status' => UserTransaction::STATUS_PENDING,
            'type' => self::faker()->randomElement(UserTransaction::TYPES),
            'user' => UserFactory::random(),
            'tariff' => null,
            'announcement' => null,
            'createdAt' => self::faker()->dateTime(),
            'updatedAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(UserTransaction $userTransaction): void {})
        ;
    }
}
