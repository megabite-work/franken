<?php

declare(strict_types=1);

namespace App\Factory;

use App\Entity\Onboarding;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

final class OnboardingFactory extends PersistentObjectFactory
{
    public function __construct() {}

    public static function class(): string
    {
        return Onboarding::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'title' => self::faker()->text(255),
            'description' => self::faker()->text(),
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
