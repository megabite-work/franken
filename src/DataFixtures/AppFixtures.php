<?php

namespace App\DataFixtures;

use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        UserFactory::new()->admin()->create();
        UserFactory::new()->operator()->create();
        UserFactory::createMany(
            5,
            fn(int $i) => [
                'phone' => "+9989{$i}1234567",
                'username' => "user{$i}",
                'bonus' => UserFactory::BONUSES[$i - 1],
            ]
        );
    }
}
