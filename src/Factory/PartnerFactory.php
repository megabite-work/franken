<?php

namespace App\Factory;

use App\Entity\AbstractUser;
use App\Entity\Partner;
use App\Enum\UserLanguage;
use App\Enum\UserRole;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class PartnerFactory extends PersistentProxyObjectFactory
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public static function class(): string
    {
        return Partner::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'login' => 'moderator',
            'fullName' => self::faker()->firstName().' '.self::faker()->lastName(),
            'password' => 'P@assword25',
            'role' => UserRole::PARTNER,
            'lang' => self::faker()->randomElement(UserLanguage::cases()),
            'isActive' => self::faker()->randomElement([true, false]),
            'createdAt' => self::faker()->dateTime(),
            'updatedAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this
            ->afterInstantiate(function (AbstractUser $user, array $attributes): void {
                $user->setPassword($this->passwordHasher->hashPassword($user, $user->getPassword()));
            });
    }
}
