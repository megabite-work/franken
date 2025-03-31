<?php

namespace App\DataFixtures;

use App\Entity\AttributeCategoryService;
use App\Entity\Service;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ServiceFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach ($this->getServices() as $service) {
            $serviceEntity = (new Service())
                ->setTitle($service['title'])
                ->setImage($service['image'])
                ->setDescription($service['description'])
                ->setPrice($service['price'])
                ->setIsMain($service['isMain'])
                ->setKey($service['key']);
            $manager->persist($serviceEntity);
            
            foreach ($service['category_ids'] as $categoryId) {
                $attributeCategoryService = (new AttributeCategoryService())
                    ->setCategory($manager->getReference('App\Entity\Category', (int) $categoryId))
                    ->setService($serviceEntity);
                $manager->persist($attributeCategoryService);
            }
        }

        $manager->flush();
    }

    public function getServices(): array
    {
        return [
            [
                'title' => ['uz' => "Ijara", 'ru' => "Аренда", 'en' => "Rental"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/150',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => true,
                'key' => 'I',
                'category_ids' => [1, 7],
            ],
            [
                'title' => ['uz' => "Sotuv", 'ru' => "Продажа", 'en' => "Sale"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/151',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => true,
                'key' => 'S',
                'category_ids' => [1, 7],
            ],
            [
                'title' => ['uz' => "Sug'urta", 'ru' => "Страхование", 'en' => "Insurance"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/152',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => false,
                'key' => null,
                'category_ids' => [1, 7],
            ],
            [
                'title' => ['uz' => "Bozor narxini baxolash", 'ru' => "Оценка рыночной цены", 'en' => "Market price assessment"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/153',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => false,
                'key' => null,
                'category_ids' => [1, 7],
            ],
            [
                'title' => ['uz' => "Foto obzor", 'ru' => "Фотообзор", 'en' => "Photo tour"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/154',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => false,
                'key' => null,
                'category_ids' => [1, 7],
            ],
            [
                'title' => ['uz' => "Video obzor", 'ru' => "Видеобзор", 'en' => "Video tour"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/155',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => false,
                'key' => null,
                'category_ids' => [1, 7],
            ],
            [
                'title' => ['uz' => "Ishonchli boshqaruv", 'ru' => "Надежное управление", 'en' => "Reliable management"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/156',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => false,
                'key' => null,
                'category_ids' => [1, 7],
            ],
            [
                'title' => ['uz' => "Ta'mirlash", 'ru' => "Ремонт", 'en' => "Repair"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/157',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => false,
                'key' => null,
                'category_ids' => [1, 7],
            ],
            [
                'title' => ['uz' => "Ta'mirlash1", 'ru' => "Ремонт", 'en' => "Repair"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/158',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => false,
                'key' => null,
                'category_ids' => [1, 7],
            ],
            [
                'title' => ['uz' => "Ta'mirlash2", 'ru' => "Ремонт", 'en' => "Repair"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/159',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => false,
                'key' => null,
                'category_ids' => [1, 7],
            ],
        ];
    }
}
