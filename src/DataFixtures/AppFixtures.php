<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Factory\IdentificationFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        UserFactory::new()->admin()->create();
        UserFactory::new()->moderator()->create();
        UserFactory::new()->create(
            [
                'phone' => "+998911234567",
                'username' => "user1",
                'bonus' => ['view' => User::DEFAULT_VIEW_COUNT, 'post' => User::DEFAULT_POST_COUNT],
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
