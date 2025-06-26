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
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => "Ko'chmas mulk", 'ru' => 'Недвижимость', 'uzc' => 'Real estate'], 'parent' => null, 'reference' => self::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => "Ko'p qavatli uy", 'ru' => 'Многоэтажный дом', 'uzc' => 'Multi-storey building'], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => 'Individual turar joy', 'ru' => 'Индивидуальное размещение', 'uzc' => 'Individual accommodation'], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => 'Noturar uy-joy', 'ru' => 'Необжитое место', 'uzc' => 'Unsettled place'], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => "Bo'sh yer", 'ru' => 'Пустое место', 'uzc' => 'Empty space'], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::ESTATE, 'title' => ['uz' => 'Boshqa', 'ru' => 'Другое', 'uzc' => 'Other'], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['type' => AnnouncementType::CAR, 'title' => ['uz' => 'Transport', 'ru' => 'Транспорт', 'uzc' => 'Transport'], 'parent' => null, 'reference' => self::TRANSPORT_REFERENCE],
        ];
    }
}
