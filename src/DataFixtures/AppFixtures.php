<?php

namespace App\DataFixtures;

use App\Factory\IdentificationFactory;
use App\Factory\PartnerFactory;
use App\Factory\StaffFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        UserFactory::new()->create(
            [
                'identification' => IdentificationFactory::createOne(
                    [
                        'createdAt' => new \DateTime(),
                        'updatedAt' => new \DateTime(),
                    ]
                ),
            ]
        );
        StaffFactory::new()->admin()->create();
        StaffFactory::createMany(
            8,
            fn ($i) => ['login' => "moderator{$i}"]
        );
        PartnerFactory::createMany(
            2,
            fn ($i) => ['login' => "partner{$i}"]
        );
        IdentificationFactory::createMany(4);
    }
}
