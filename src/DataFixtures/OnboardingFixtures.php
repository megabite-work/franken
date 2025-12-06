<?php

namespace App\DataFixtures;

use App\Entity\Onboarding;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class OnboardingFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $onboarding = (new Onboarding())
            ->setTitle('Welcome to the App')
            ->setDescription('This is the first step of your onboarding process.')
            ->setImage('https://via.placeholder.com/150')
            ->setOrder(1);
        $manager->persist($onboarding);
        $manager->flush();
    }
}
