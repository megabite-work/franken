<?php

namespace App\DataFixtures;

use App\DataFixtures\CategoryFixtures;
use App\DataFixtures\ServiceFixtures;
use App\Entity\Attribute;
use App\Entity\AttributeCategoryService;
use App\Entity\Category;
use App\Entity\Service;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\String\Slugger\SluggerInterface;

class AttributeFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(
        private SluggerInterface $slugger,
        private EntityManagerInterface $em
    ) {}

    public function load(ObjectManager $manager): void
    {
        $serviceIds = [1, 2];
        foreach ($this->getAttributes() as $attribute) {
            $key = $this->slugger->slug($attribute['title']['uz'], '_')->lower();
            $attributeEntity = (new Attribute())
                ->setTitle($attribute['title'])
                ->setKey($key)
                ->setType($attribute['type']);
            $manager->persist($attributeEntity);

            foreach ($serviceIds as $serviceId) {
                $service = $this->em->getReference(Service::class, $serviceId);
                foreach ($attribute['category_ids'] as $categoryId) {
                    $category = $this->em->getReference(Category::class, $categoryId);
                    $manager->persist((new AttributeCategoryService())
                        ->setCategory($category)
                        ->setService($service)
                        ->setAttribute($attributeEntity));
                }
            }
        }

        $manager->flush();
    }

    public function getAttributes(): array
    {
        return [
            [
                'title' => ['uz' => "Qurilish materiallari", 'ru' => "Материалы строительства", 'uzc' => "Construction materials"],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4]
            ],
            [
                'title' => ['uz' => "Honadon tafsilotlari", 'ru' => "Основные характеристики", 'uzc' => "Main characteristics"],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4]
            ],
            [
                'title' => ['uz' => "Atrofdagi obyektlar", 'ru' => "Объекты на территории", 'uzc' => "Objects on the territory"],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4, 5, 6]
            ],
            [
                'title' => ['uz' => "Narx ma'lumotlari", 'ru' => "Цены", 'uzc' => "Prices"],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4, 5, 6]
            ],
            [
                'title' => ['uz' => "Infratuzilma", 'ru' => "Инфраструктура", 'uzc' => "Infrastructure"],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4, 5, 6]
            ],
            [
                'title' => ['uz' => "Necha qavatli", 'ru' => "Количество этажей", 'uzc' => "Number of floors"],
                'type' => 'number',
                'category_ids' => [2, 3, 4]
            ],
            [
                'title' => ['uz' => "Xonalar soni", 'ru' => "Количество комнат", 'uzc' => "Number of rooms"],
                'type' => 'number',
                'category_ids' => [2, 3, 4]
            ],
            [
                'title' => ['uz' => "Nechanchi qavat", 'ru' => "Номер этажа", 'uzc' => "Floor number"],
                'type' => 'number',
                'category_ids' => [2, 3, 4]
            ],
            [
                'title' => ['uz' => "Ta'miri va jihozlari", 'ru' => "Ремонт и оборудование", 'uzc' => "Repair and equipment"],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4]
            ],
            [
                'title' => ['uz' => "Qo'shimcha qulayliklar", 'ru' => "Дополнительные удобства", 'uzc' => "Additional comforts"],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4]
            ],
            [
                'title' => ['uz' => "Darvozalar soni", 'ru' => "Количество ворот", 'uzc' => "Number of gates"],
                'type' => 'number',
                'category_ids' => [3, 4]
            ],
            [
                'title' => ['uz' => "Qurilish uslubi", 'ru' => "Стиль строительства", 'uzc' => "Construction style"],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4]
            ],
            [
                'title' => ['uz' => "Uy planirovkasi", 'ru' => "Планировка дома", 'uzc' => "House planning"],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4]
            ],
            [
                'title' => ['uz' => "Turi", 'ru' => "Тип", 'uzc' => "Type"],
                'type' => 'checkbox',
                'category_ids' => [4]
            ],
        ];
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
            ServiceFixtures::class
        ];
    }
}
