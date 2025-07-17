<?php

namespace App\Factory;

use App\Entity\AbstractUser;
use App\Entity\Staff;
use App\Enum\ModeratorScope;
use App\Enum\ModeratorType;
use App\Enum\UserLanguage;
use App\Enum\UserRole;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class StaffFactory extends PersistentProxyObjectFactory
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public static function class(): string
    {
        return Staff::class;
    }

    public function admin(): self
    {
        return $this->with([
            'login' => 'admin',
            'role' => UserRole::ADMIN,
        ]);
    }

    protected function defaults(): array
    {
        $type = self::faker()->randomElement(ModeratorType::cases());
        $scopes = $type->scopes();
        
        return [
            'login' => 'moderator',
            'fullName' => self::faker()->firstName().' '.self::faker()->lastName(),
            'password' => 'P@assword25',
            'role' => UserRole::MODERATOR,
            'types' => [$type],
            'scopes' => [self::faker()->randomElement($scopes)],
            'lang' => self::faker()->randomElement(UserLanguage::cases()),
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
