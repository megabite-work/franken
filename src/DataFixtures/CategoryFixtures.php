<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public const REAL_ESTATE_REFERENCE = 'real-estate';
    public const TRANSPORT_REFERENCE = 'transport';
    
    public function load(ObjectManager $manager): void
    {
        foreach ($this->getCategories() as $category) {
            $categoryEntity = (new Category())
                ->setTitle($category['title'])
                ->setParent($category['parent'] ? $this->getReference($category['parent'], Category::class) : null);
            $manager->persist($categoryEntity);
            
            if ($category['parent'] === null) {
                $this->addReference($category['reference'], $categoryEntity);
            }
        }
        
        $manager->flush();
    }

    public function getCategories(): array
    {
        return [
            ['title' => ['uz' => "Ko'chmas mulk", 'ru' => "Недвижимость", 'uzc' => "Real estate"], 'parent' => null, 'reference' => self::REAL_ESTATE_REFERENCE],
            ['title' => ['uz' => "Ko'p qavatli uy", 'ru' => "Многоэтажный дом", 'uzc' => "Multi-storey building"], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['title' => ['uz' => "Individual turar joy", 'ru' => "Индивидуальное размещение", 'uzc' => "Individual accommodation"], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['title' => ['uz' => "Noturar uy-joy", 'ru' => "Необжитое место", 'uzc' => "Unsettled place"], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['title' => ['uz' => "Bo'sh yer", 'ru' => "Пустое место", 'uzc' => "Empty space"], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['title' => ['uz' => "Boshqa", 'ru' => "Другое", 'uzc' => "Other"], 'parent' => static::REAL_ESTATE_REFERENCE],
            ['title' => ['uz' => "Transport", 'ru' => "Транспорт", 'uzc' => "Transport"], 'parent' => null, 'reference' => self::TRANSPORT_REFERENCE],
        ];
    }
}
