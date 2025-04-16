<?php

namespace App\Factory;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class UserFactory extends PersistentProxyObjectFactory
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher) {}

    public static function class(): string
    {
        return User::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'phone' => "+998901234567",
            'username' => 'username',
            'password' => 'P@assword25',
            'pincode' => '1234',
            'createdAt' => self::faker()->dateTime(),
            'updatedAt' => self::faker()->dateTime(),
            'bonus' => ['view' => 3, 'announcement' => 1]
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
