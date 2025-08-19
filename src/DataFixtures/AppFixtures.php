<?php

namespace App\DataFixtures;

use App\Entity\UserTransaction;
use App\Factory\IdentificationFactory;
use App\Factory\PartnerFactory;
use App\Factory\PartnerServiceFactory;
use App\Factory\ServiceFactory;
use App\Factory\StaffFactory;
use App\Factory\UserFactory;
use App\Factory\UserTransactionFactory;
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
            fn($i) => ['login' => "moderator{$i}"]
        );
        PartnerFactory::createMany(
            2,
            fn($i) => ['login' => "partner{$i}"]
        );
        IdentificationFactory::createMany(4);
        ServiceFactory::createMany(12);
        PartnerServiceFactory::createMany(12, fn($i) => ['service' => ServiceFactory::random(), 'partner' => PartnerFactory::random()]);
        UserTransactionFactory::createMany(5, fn($i) => [
            'type' => UserTransaction::INPUT,
            'status' => UserTransaction::STATUS_SUCCESS,
            'amount' => rand(10000, 100000),
        ]);
        
    }
}
