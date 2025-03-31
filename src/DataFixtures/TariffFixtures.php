<?php

namespace App\DataFixtures;

use App\Entity\Tariff;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TariffFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach ($this->getTariffs() as $tariff) {
            $tariffEntity = (new Tariff())
                ->setTitle($tariff['title'])
                ->setLimit($tariff['limit'])
                ->setPrice($tariff['price'])
                ->setSale($tariff['sale'])
                ->setBillingCycle($tariff['billingCycle'])
                ->setExpiresAt(new \DateTime('+1 month'));
            $manager->persist($tariffEntity);
        }

        $manager->flush();
    }

    public function getTariffs(): array
    {
        return [
            [
                'title' => 'Ekonom',
                'limit' => 600,
                'price' => 50_000,
                'sale' => 0,
                'billingCycle' => 'monthly',
            ],
            [
                'title' => 'Profesional',
                'limit' => 2_000,
                'price' => 100_000,
                'sale' => 0,
                'billingCycle' => 'monthly',
            ],
            [
                'title' => 'Premium',
                'limit' => 10_000,
                'price' => 300_000,
                'sale' => 0,
                'billingCycle' => 'monthly',
            ],
        ];
    }
}
