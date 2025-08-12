<?php

namespace App\DataFixtures;

use App\Entity\Service;
use App\Enum\AnnouncementType;
use App\Factory\PartnerFactory;
use App\Factory\PartnerServiceFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ServiceFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach ($this->getServices() as $service) {
            foreach (AnnouncementType::cases() as $type) {
                $isActive = 1 === rand(0, 1);
                $entity = (new Service())
                    ->setTitle($service['title'])
                    ->setImage($service['image'])
                    ->setDescription($service['description'])
                    ->setPrice($service['price'])
                    ->setType($service['type'])
                    ->setActive($isActive)
                    ->setKey($service['key'])
                    ->setSort($service['sort'])
                    ->setAnnouncementType($type);
                $manager->persist($entity);

                PartnerServiceFactory::createOne(['service' => $entity, 'partner' => PartnerFactory::random()]);
            }
        }

        $manager->flush();
    }

    public function getServices(): array
    {
        return [
            [
                'title' => ['uz' => "Sug'urta", 'ru' => 'Страхование', 'uzc' => 'Insurance'],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/152',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_MANAGEMENT,
                'key' => null,
                'sort' => 1,
            ],
            [
                'title' => ['uz' => 'Bozor narxini baxolash', 'ru' => 'Оценка рыночной цены', 'uzc' => 'Market price assessment'],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/153',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_SALE,
                'key' => null,
                'sort' => 4,
            ],
            [
                'title' => ['uz' => 'Foto obzor', 'ru' => 'Фотообзор', 'uzc' => 'Photo tour'],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/154',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_SALE,
                'key' => null,
                'sort' => 2,
            ],
            [
                'title' => ['uz' => 'Video obzor', 'ru' => 'Видеобзор', 'uzc' => 'Video tour'],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/155',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_SALE,
                'key' => null,
                'sort' => 3,
            ],
            [
                'title' => ['uz' => 'Ishonchli boshqaruv', 'ru' => 'Надежное управление', 'uzc' => 'Reliable management'],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/156',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_MANAGEMENT,
                'key' => null,
                'sort' => 5,
            ],
            [
                'title' => ['uz' => "Ta'mirlash", 'ru' => 'Ремонт', 'uzc' => 'Repair'],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/157',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_MANAGEMENT,
                'key' => null,
                'sort' => 6,
            ],
        ];
    }
}
