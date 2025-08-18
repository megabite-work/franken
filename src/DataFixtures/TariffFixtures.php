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
                ->setType($tariff['type'])
                ->setIsActive(true);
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
                'billingCycle' => Tariff::MONTHLY,
                'type' => Tariff::TYPE_BASE,
            ],
            [
                'title' => 'Profesional',
                'limit' => 2_000,
                'price' => 100_000,
                'sale' => 0,
                'billingCycle' => Tariff::MONTHLY,
                'type' => Tariff::TYPE_BASE,
            ],
            [
                'title' => 'Premium',
                'limit' => 10_000,
                'price' => 300_000,
                'sale' => 0,
                'billingCycle' => Tariff::MONTHLY,
                'type' => Tariff::TYPE_BASE,
            ],
            [
                'title' => 'Paketsiz',
                'limit' => 0,
                'price' => 1000,
                'sale' => 0,
                'billingCycle' => null,
                'type' => Tariff::TYPE_VIEW,
            ],
            [
                'title' => "E'lon joylashtirish",
                'limit' => 1,
                'price' => 20_000,
                'sale' => 0,
                'billingCycle' => Tariff::DAILY,
                'type' => Tariff::TYPE_POST,
            ],
            [
                'title' => "E'lon joylashtirish",
                'limit' => 3,
                'price' => 50_000,
                'sale' => 0,
                'billingCycle' => Tariff::DAILY,
                'type' => Tariff::TYPE_POST,
            ],
            [
                'title' => "E'lon joylashtirish",
                'limit' => 5,
                'price' => 70_000,
                'sale' => 0,
                'billingCycle' => Tariff::DAILY,
                'type' => Tariff::TYPE_POST,
            ],
            [
                'title' => "E'lon joylashtirish",
                'limit' => 10,
                'price' => 100_000,
                'sale' => 0,
                'billingCycle' => Tariff::DAILY,
                'type' => Tariff::TYPE_POST,
            ],
            [
                'title' => "TOP ko'tarish",
                'limit' => 3,
                'price' => 25_000,
                'sale' => 0,
                'billingCycle' => Tariff::DAILY,
                'type' => Tariff::TYPE_TOP,
            ],
            [
                'title' => "TOP ko'tarish",
                'limit' => 5,
                'price' => 35_000,
                'sale' => 0,
                'billingCycle' => Tariff::DAILY,
                'type' => Tariff::TYPE_TOP,
            ],
            [
                'title' => "TOP ko'tarish",
                'limit' => 10,
                'price' => 50_000,
                'sale' => 0,
                'billingCycle' => Tariff::DAILY,
                'type' => Tariff::TYPE_TOP,
            ],
            [
                'title' => "Ko'chmas mulkni davlat bazasidan yangilash",
                'limit' => 0,
                'price' => 50_000,
                'sale' => 0,
                'billingCycle' => null,
                'type' => Tariff::TYPE_FETCH_ESTATES,
            ],
            [
                'title' => 'Transport vositasini davlat bazasidan yangilash',
                'limit' => 0,
                'price' => 50_000,
                'sale' => 0,
                'billingCycle' => null,
                'type' => Tariff::TYPE_FETCH_CARS,
            ],
        ];
    }
}
