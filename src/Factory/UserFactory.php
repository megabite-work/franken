<?php

namespace App\Factory;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class UserFactory extends PersistentProxyObjectFactory
{
    public const BONUSES = [
        ['view' => User::DEFAULT_VIEW_COUNT, 'post' => User::DEFAULT_POST_COUNT],
        ['view' => User::DEFAULT_VIEW_COUNT],
        ['post' => User::DEFAULT_POST_COUNT],
        ['view' => User::DEFAULT_VIEW_COUNT - 1],
        null,
    ];
    
    public function __construct(private UserPasswordHasherInterface $passwordHasher) {}

    public static function class(): string
    {
        return User::class;
    }

    public function admin(): self
    {
        return $this->with([
            'username' => 'admin',
            'role' => User::ROLE_ADMIN,
            'phone' => "+998901234567",
            'balance' => 0,
        ]);
    }

    public function moderator(): self
    {
        return $this->with([
            'username' => 'moderator',
            'role' => User::ROLE_MODERATOR,
            'phone' => "+998991234567",
            'balance' => 0,
        ]);
    }

    protected function defaults(): array|callable
    {
        return [
            'phone' => "+998911234567",
            'username' => 'user',
            'firstName' => self::faker()->firstName(),
            'lastName' => self::faker()->lastName(),
            'password' => 'P@assword25',
            'pincode' => '1234',
            'role' => User::ROLE_USER,
            'bonus' => null,
            'lang' => self::faker()->randomElement(User::ALL_LANGUAGES),
            'balance' => self::faker()->randomElement([100000, 0]),
            'identification' => null,
            'createdAt' => self::faker()->dateTime(),
            'updatedAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this
            ->afterInstantiate(function (User $user, array $attributes): void {
                $user->setPassword($this->passwordHasher->hashPassword($user, $user->getPassword()))
                    ->setPincode(password_hash($user->getPincode(), PASSWORD_DEFAULT));
            });
    }
}
