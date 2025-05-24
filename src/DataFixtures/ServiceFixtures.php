<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\CategoryServiceEntity;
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
                ->setType($service['type'])
                ->setIsActive($service['isActive'])
                ->setKey($service['key'])
                ->setSort($service['sort']);
            $manager->persist($serviceEntity);

            foreach ($service['category_ids'] as $categoryId => $isActive) {
                $categoryServiceEntity = (new CategoryServiceEntity())
                    ->setCategory($manager->getReference(Category::class, (int) $categoryId))
                    ->setService($serviceEntity)
                    ->setIsActive($isActive);
                $manager->persist($categoryServiceEntity);
            }
        }

        $manager->flush();
    }

    public function getServices(): array
    {
        return [
            [
                'title' => ['uz' => "Ijara", 'ru' => "Аренда", 'uzc' => "Rental"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/150',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_MAIN,
                'isActive' => true,
                'key' => 'I',
                'sort' => 1,
                'category_ids' => [1 => true, 7 => false],
            ],
            [
                'title' => ['uz' => "Sotuv", 'ru' => "Продажа", 'uzc' => "Sale"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/151',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_MAIN,
                'isActive' => true,
                'key' => 'S',
                'sort' => 2,
                'category_ids' => [1 => true, 7 => true],
            ],
            [
                'title' => ['uz' => "Sug'urta", 'ru' => "Страхование", 'uzc' => "Insurance"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/152',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_MANAGEMENT,
                'isActive' => false,
                'key' => null,
                'sort' => 1,
                'category_ids' => [1 => false, 7 => false],
            ],
            [
                'title' => ['uz' => "Bozor narxini baxolash", 'ru' => "Оценка рыночной цены", 'uzc' => "Market price assessment"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/153',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_SALE,
                'isActive' => false,
                'key' => null,
                'sort' => 1,
                'category_ids' => [1 => false, 7 => false],
            ],
            [
                'title' => ['uz' => "Foto obzor", 'ru' => "Фотообзор", 'uzc' => "Photo tour"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/154',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_SALE,
                'isActive' => false,
                'key' => null,
                'sort' => 2,
                'category_ids' => [1 => false, 7 => false],
            ],
            [
                'title' => ['uz' => "Video obzor", 'ru' => "Видеобзор", 'uzc' => "Video tour"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/155',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_SALE,
                'isActive' => false,
                'key' => null,
                'sort' => 3,
                'category_ids' => [1 => false, 7 => false],
            ],
            [
                'title' => ['uz' => "Ishonchli boshqaruv", 'ru' => "Надежное управление", 'uzc' => "Reliable management"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/156',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_MANAGEMENT,
                'isActive' => false,
                'key' => null,
                'sort' => 2,
                'category_ids' => [1 => false, 7 => false],
            ],
            [
                'title' => ['uz' => "Ta'mirlash", 'ru' => "Ремонт", 'uzc' => "Repair"],
                'price' => 10000,
                'image' => 'https://via.placeholder.com/157',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_MANAGEMENT,
                'isActive' => false,
                'key' => null,
                'sort' => 3,
                'category_ids' => [1 => false, 7 => false],
            ],
            [
                'title' => ['uz' => "Mulklarni olish/yangilash", 'ru' => "Получение/обновление недвижимости", 'uzc' => "Real estate acquisition/update"],
                'price' => 20_000,
                'image' => 'https://via.placeholder.com/159',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_INTERNAL,
                'isActive' => true,
                'sort' => 1,
                'key' => RealEstate::FETCH_SERVICE_KEY,
                'category_ids' => [1 => true],
            ],
            [
                'title' => ['uz' => "E'lon kontaktini ko'rish", 'ru' => "Просмотреть контакты объявления", 'uzc' => "View announcement contact"],
                'price' => 10_000,
                'image' => 'https://via.placeholder.com/159',
                'description' => ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'],
                'type' => Service::TYPE_INTERNAL,
                'isActive' => true,
                'sort' => 2,
                'key' => RealEstateAnnouncement::VIEW_CONTACT_SERVICE_KEY,
                'category_ids' => [1 => true],
            ],
        ];
    }
}
