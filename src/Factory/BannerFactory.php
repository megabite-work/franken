<?php

declare(strict_types=1);

namespace App\Factory;

use App\Entity\Banner;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

final class BannerFactory extends PersistentObjectFactory
{
    public function __construct() {}

    public static function class(): string
    {
        return Banner::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'title' => self::faker()->text(255),
            'link' => self::faker()->url(),
            'image' => self::faker()->imageUrl(),
            'order' => self::faker()->numberBetween(1, 100),
            'active' => (bool) random_int(0, 1),
            'createdAt' => new \DateTimeImmutable(),
            'updatedAt' => new \DateTimeImmutable(),
        ];
    }

    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Onboarding $onboarding): void {})
        ;
    }
}
