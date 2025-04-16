<?php

namespace App\DataFixtures;

use App\Entity\AttributeCategoryService;
use App\Entity\Category;
use App\Entity\RealEstate;
use App\Entity\RealEstateAnnouncement;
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
                    ->setCategory($manager->getReference(Category::class, (int) $categoryId))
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
                'title' => ['uz' => "Mulklarni olish/yangilash", 'ru' => "Получение/обновление недвижимости", 'en' => "Real estate acquisition/update"],
                'price' => 20_000,
                'image' => 'https://via.placeholder.com/159',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => false,
                'key' => RealEstate::FETCH_SERVICE_KEY,
                'category_ids' => [1],
            ],
            [
                'title' => ['uz' => "E'lon kontaktini ko'rish", 'ru' => "Просмотреть контакты объявления", 'en' => "View announcement contact"],
                'price' => 10_000,
                'image' => 'https://via.placeholder.com/159',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'en' => 'Lorem ipsum dolor sit amet.'],
                'isMain' => false,
                'key' => RealEstateAnnouncement::VIEW_CONTACT_SERVICE_KEY,
                'category_ids' => [1],
            ],
        ];
    }
}
