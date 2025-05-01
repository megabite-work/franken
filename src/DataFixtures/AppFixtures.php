<?php

namespace App\DataFixtures;

use App\Factory\IdentificationFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        UserFactory::new()->admin()->create();
        UserFactory::new()->operator()->create();
        UserFactory::new()->create(
            [
                'phone' => "+998911234567",
                'username' => "user1",
                'bonus' => ['view' => 3, 'announcement' => 1],
                'identification' => IdentificationFactory::createOne(
                    [
                        'createdAt' => new \DateTime(),
                        'updatedAt' => new \DateTime()
                    ]
                ),
            ]
        );
        IdentificationFactory::createMany(4);
    }
}
