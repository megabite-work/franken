<?php

namespace App\Factory;

use App\Entity\User;
use App\Enum\UserDefaultCount;
use App\Enum\UserLanguage;
use App\Enum\UserRole;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class UserFactory extends PersistentProxyObjectFactory
{
    public const BONUSES = [
        ['view' => UserDefaultCount::VIEW->value, 'post' => UserDefaultCount::POST->value],
        ['view' => UserDefaultCount::VIEW->value],
        ['post' => UserDefaultCount::POST->value],
        ['view' => UserDefaultCount::VIEW->value - 1],
        null,
    ];

    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public static function class(): string
    {
        return User::class;
    }

    protected function defaults(): array
    {
        return [
            'phone' => '998901234567',
            'firstName' => self::faker()->firstName(),
            'lastName' => self::faker()->lastName(),
            'password' => 'P@assword25',
            'pincode' => '1234',
            'isEnabledPushNotification' => self::faker()->boolean(),
            'role' => UserRole::USER,
            'bonus' => self::faker()->randomElement(self::BONUSES),
            'lang' => self::faker()->randomElement(UserLanguage::cases()),
            'balance' => self::faker()->randomElement([100000, 0]),
            'identification' => null,
            'createdAt' => self::faker()->dateTime(),
            'updatedAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this
            ->afterInstantiate(function (User $user, array $attributes, UserFactory $factory): void {
                $user->setPassword($this->passwordHasher->hashPassword($user, $user->getPassword()))
                    ->setPincode(password_hash($user->getPincode(), PASSWORD_DEFAULT));
            });
    }
}
