<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\CategoryDealType;
use App\Enum\AnnouncementType;
use App\Enum\DealType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public const REAL_ESTATE_REFERENCE = 'realestate';
    public const TRANSPORT_REFERENCE = 'usercar';

    public function load(ObjectManager $manager): void
    {
        foreach ($this->getCategories() as $category) {
            $categoryEntity = (new Category())
                ->setTitle($category['title'])
                ->setType($category['type'])
                ->setParent($category['parent'] ? $this->getReference($category['parent'], Category::class) : null);
            $manager->persist($categoryEntity);

            if (null === $category['parent']) {
                $this->addReference($category['reference'], $categoryEntity);
                foreach (DealType::cases() as $dealType) {
                    $isActive = $category['reference'] === self::TRANSPORT_REFERENCE && $dealType === DealType::RENT ? false : true;
                    $manager->persist((new CategoryDealType())
                        ->setCategory($categoryEntity)
                        ->setDealType($dealType)
                        ->setActive($isActive));
                }
            }
        }

        $manager->flush();
    }

    public function getCategories(): array
    {
        return [
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => "Ko'chmas mulk", 'ru' => 'Недвижимость', 'uzc' => 'Кўчмас мулк'], 'parent' => null, 'reference' => static::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => "Ko'p qavatli turar joylar (kvartira)", 'ru' => "Многоэтажные жилые дома (квартира)", 'uzc' => 'Кўп қаватли турар жойлар (квартира)'], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => "Turar joy uchastkasi (hovli)", 'ru' => "Жилой участок (дворик, Индивидуальный дом)", 'uzc' => "Турар жой участкаси (ҳовли)"], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => 'Noturar-joy obyektlari', 'ru' => 'Необжитое место', 'uzc' => 'Нотурар-жой обьектлари'], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => "Yerlar", 'ru' => 'Пустое место', 'uzc' => 'Ерлар'], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => 'Boshqa', 'ru' => 'Другое', 'uzc' => 'Бошқа'], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => 'Transport', 'ru' => 'Транспорт', 'uzc' => 'Transport'], 'parent' => null, 'reference' => static::TRANSPORT_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => 'Avtobus', 'ru' => 'Автобус', 'uzc' => 'Автобус'], 'parent' => static::TRANSPORT_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => 'Yengil mashina', 'ru' => 'Легковой автомобиль', 'uzc' => 'Енгил машина'], 'parent' => static::TRANSPORT_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => 'Tirkama', 'ru' => 'Прицеп', 'uzc' => 'Тиркама'], 'parent' => static::TRANSPORT_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => 'Motosikl', 'ru' => 'Мотоцикл', 'uzc' => 'Мотоцикл'], 'parent' => static::TRANSPORT_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => 'Elektromobil', 'ru' => 'Электротранспорт', 'uzc' => 'Электромобиль'], 'parent' => static::TRANSPORT_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => 'Yuk mashina', 'ru' => 'Грузовой автомобиль', 'uzc' => 'Юк машина'], 'parent' => static::TRANSPORT_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => 'Mikroavtobus', 'ru' => 'Микроавтобус', 'uzc' => 'Микроавтобус'], 'parent' => static::TRANSPORT_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => 'Maxsus transport', 'ru' => 'Спецтранспорт', 'uzc' => 'Махсус транспорт'], 'parent' => static::TRANSPORT_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => 'Boshqa', 'ru' => 'Другой', 'uzc' => 'Бошка'], 'parent' => static::TRANSPORT_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => "Yuk va yo'lovchi tashuvchi", 'ru' => 'Грузопассажирский', 'uzc' => 'Юк ва йуловчи ташувчи'], 'parent' => static::TRANSPORT_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => "Yarim tirkama", 'ru' => 'Полуприцеп', 'uzc' => 'Ярим тиркама'], 'parent' => static::TRANSPORT_REFERENCE],
        ];
    }
}
