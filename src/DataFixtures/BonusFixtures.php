<?php

namespace App\DataFixtures;

use App\Entity\Bonus;
use App\Enum\UserDefaultCount;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class BonusFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach ($this->getBonuses() as $bonus) {
            $bonusEntity = (new Bonus())
                ->setTitle($bonus['title'])
                ->setKey($bonus['key'])
                ->setValue($bonus['value']);
            $manager->persist($bonusEntity);
        }

        $manager->flush();
    }

    public function getBonuses(): array
    {
        return [
            [
                'title' => "Bepul e'lon ko'rish soni",
                'key' => UserDefaultCount::VIEW,
                'value' => '3',
            ],
            [
                'title' => "Bepul e'lon joylashtirish soni",
                'key' => UserDefaultCount::POST,
                'value' => '1',
            ],
            [
                'title' => "Bepul e'lon joylashtirish muddati (kun)",
                'key' => UserDefaultCount::DURATION,
                'value' => '10',
            ],
        ];
    }
}
