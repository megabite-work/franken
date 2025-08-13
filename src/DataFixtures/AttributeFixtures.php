<?php

namespace App\DataFixtures;

use App\Entity\Attribute;
use App\Entity\AttributeCategoryDealType;
use App\Entity\AttributeValue;
use App\Entity\Category;
use App\Enum\DealType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\String\Slugger\SluggerInterface;

class AttributeFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(
        private SluggerInterface $slugger,
        private EntityManagerInterface $em,
    ) {}

    public function load(ObjectManager $manager): void
    {
        $i = 1;
        foreach ($this->getAttributes() as $attribute) {
            $attributeEntity = (new Attribute())
                ->setTitle($attribute['title'])
                ->setKey($attribute['key'])
                ->setType($attribute['type']);
            $manager->persist($attributeEntity);

            foreach ($attribute['values'] as $value) {
                $attributeValue = (new AttributeValue())
                    ->setTitle($value)
                    ->setAttribute($attributeEntity);
                $manager->persist($attributeValue);
            }

            foreach (DealType::cases() as $dealType) {
                foreach ($attribute['category_ids'] as $categoryId) {
                    $category = $this->em->getReference(Category::class, $categoryId);
                    $manager->persist((new AttributeCategoryDealType())
                        ->setCategory($category)
                        ->setDealType($dealType)
                        ->setType($attribute['viewType'])
                        ->setPosition($i)
                        ->setAttribute($attributeEntity));
                    $i++;
                }
            }
        }

        $manager->flush();
    }

    public function getAttributes(): array
    {
        return [
            [
                'title' => ['uz' => 'Qurilish materiallari', 'ru' => 'Материалы строительства', 'uzc' => 'Construction materials'],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4],
                'values' => [
                    ['uz' => 'Beton', 'ru' => 'Бетон', 'uzc' => 'Concrete'],
                    ['uz' => "G'isht", 'ru' => 'Кирпич', 'uzc' => 'Brick'],
                    ['uz' => 'Gazoblok', 'ru' => 'Газоблок', 'uzc' => 'Gas block'],
                    ['uz' => 'Boshqa', 'ru' => 'Другое', 'uzc' => 'Other'],
                ],
                'viewType' => AttributeCategoryDealType::TYPE_MAIN,
                'key' => 'building_materials',
            ],
            [
                'title' => ['uz' => 'Honadon tafsilotlari', 'ru' => 'Основные характеристики', 'uzc' => 'Main characteristics'],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4],
                'values' => [
                    ['uz' => 'Torets', 'ru' => 'Торец', 'uzc' => 'End'],
                    ['uz' => 'Burchak', 'ru' => 'Угол', 'uzc' => 'Corner'],
                    ['uz' => 'Podval', 'ru' => 'Подвал', 'uzc' => 'Basement'],
                    ['uz' => 'Oshxona', 'ru' => 'Кухня', 'uzc' => 'Kitchen'],
                    ['uz' => 'Yotoqxona', 'ru' => 'Спальня', 'uzc' => 'Bedroom'],
                    ['uz' => 'Bolalar xonasi', 'ru' => 'Детская комната', 'uzc' => "Children's room"],
                    ['uz' => 'Zal', 'ru' => 'Гостиная', 'uzc' => 'Living room'],
                    ['uz' => 'Kirish xonasi', 'ru' => 'Прихожая', 'uzc' => 'Hallway'],
                    ['uz' => 'Boshqa', 'ru' => 'Другое', 'uzc' => 'Other'],
                ],
                'viewType' => AttributeCategoryDealType::TYPE_MAIN,
                'key' => 'home_details',
            ],
            [
                'title' => ['uz' => 'Atrofdagi obyektlar', 'ru' => 'Объекты на территории', 'uzc' => 'Objects on the territory'],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4, 5, 6],
                'values' => [
                    ['uz' => 'Avtoturargoh', 'ru' => 'Автостоянка', 'uzc' => 'Parking'],
                    ['uz' => "Suv qudug'i", 'ru' => 'Скважина', 'uzc' => 'Well'],
                    ['uz' => 'Yashil maydon', 'ru' => 'Зеленая зона', 'uzc' => 'Green area'],
                    ['uz' => 'Bozor', 'ru' => 'Рынок', 'uzc' => 'Market'],
                    ['uz' => 'Bolalar maydoni', 'ru' => 'Детская площадка', 'uzc' => "Children's playground"],
                    ['uz' => 'Sport maydoni', 'ru' => 'Спортивная площадка', 'uzc' => 'Sports ground'],
                    ['uz' => 'Boshqa', 'ru' => 'Другое', 'uzc' => 'Other'],
                ],
                'viewType' => AttributeCategoryDealType::TYPE_LOCATION,
                'key' => 'surrounding_objects',
            ],
            [
                'title' => ['uz' => "Narx ma'lumotlari", 'ru' => 'Цены', 'uzc' => 'Prices'],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4, 5, 6],
                'values' => [
                    ['uz' => 'Narxi kelishiladi', 'ru' => 'Цена договорная', 'uzc' => 'Price negotiable'],
                    ['uz' => 'Ayirboshlash mumkin', 'ru' => 'Возможен обмен', 'uzc' => 'Exchange possible'],
                    ['uz' => 'Nasiya savdo orqali', 'ru' => 'Возможна рассрочка', 'uzc' => 'Installment possible'],
                    ['uz' => 'Ipoteka', 'ru' => 'Ипотека', 'uzc' => 'Mortgage'],
                ],
                'viewType' => AttributeCategoryDealType::TYPE_PRICE,
                'key' => 'price_options',
            ],
            [
                'title' => ['uz' => 'Infratuzilma', 'ru' => 'Инфраструктура', 'uzc' => 'Infrastructure'],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4, 5, 6],
                'values' => [
                    ['uz' => 'Elektr energiyasi', 'ru' => 'Электричество', 'uzc' => 'Electricity'],
                    ['uz' => 'Gaz', 'ru' => 'Газ', 'uzc' => 'Gas'],
                    ['uz' => 'Suv', 'ru' => 'Вода', 'uzc' => 'Water'],
                    ['uz' => 'Kanalizatsiya', 'ru' => 'Канализация', 'uzc' => 'Sewage'],
                    ['uz' => 'Internet', 'ru' => 'Интернет', 'uzc' => 'Internet'],
                    ['uz' => 'Telefon aloqa', 'ru' => 'Телефонная связь', 'uzc' => 'Telephone communication'],
                ],
                'viewType' => AttributeCategoryDealType::TYPE_MAIN,
                'key' => 'infrastructures',
            ],
            [
                'title' => ['uz' => 'Necha qavatli', 'ru' => 'Количество этажей', 'uzc' => 'Number of floors'],
                'type' => 'number',
                'category_ids' => [2, 3, 4],
                'values' => [],
                'viewType' => AttributeCategoryDealType::TYPE_MAIN,
                'key' => 'floor_count',
            ],
            [
                'title' => ['uz' => 'Xonalar soni', 'ru' => 'Количество комнат', 'uzc' => 'Number of rooms'],
                'type' => 'number',
                'category_ids' => [2, 3, 4],
                'values' => [],
                'viewType' => AttributeCategoryDealType::TYPE_MAIN,
                'key' => 'room_count',
            ],
            [
                'title' => ['uz' => 'Nechanchi qavat', 'ru' => 'Номер этажа', 'uzc' => 'Floor number'],
                'type' => 'number',
                'category_ids' => [2, 3, 4],
                'values' => [],
                'viewType' => AttributeCategoryDealType::TYPE_MAIN,
                'key' => 'floor',
            ],
            [
                'title' => ['uz' => "Ta'miri va jihozlari", 'ru' => 'Ремонт и оборудование', 'uzc' => 'Repair and equipment'],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4],
                'values' => [
                    ['uz' => "Yaqinda ta'mirlangan", 'ru' => 'Недавно отремонтирован', 'uzc' => 'Recently renovated'],
                    ['uz' => 'Yashash uchun tayyor', 'ru' => 'Готов к проживанию', 'uzc' => 'Ready to live'],
                    ['uz' => 'Mebel bilan', 'ru' => 'С мебелью', 'uzc' => 'With furniture'],
                    ['uz' => 'Boshqa', 'ru' => 'Другое', 'uzc' => 'Other'],
                ],
                'viewType' => AttributeCategoryDealType::TYPE_MAIN,
                'key' => 'equipment',
            ],
            [
                'title' => ['uz' => "Qo'shimcha qulayliklar", 'ru' => 'Дополнительные удобства', 'uzc' => 'Additional comforts'],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4],
                'values' => [
                    ['uz' => 'Balkon', 'ru' => 'Балкон', 'uzc' => 'Balcony'],
                    ['uz' => 'Lifti bor', 'ru' => 'Есть лифт', 'uzc' => 'There is an elevator'],
                    ['uz' => 'Konditsioner', 'ru' => 'Кондиционер', 'uzc' => 'Air conditioner'],
                    ['uz' => 'Mebelli', 'ru' => 'С мебелью', 'uzc' => 'With furniture'],
                    ['uz' => 'Yopiq hovli', 'ru' => 'Закрытый двор', 'uzc' => 'Closed yard'],
                ],
                'viewType' => AttributeCategoryDealType::TYPE_ADDITIONAL,
                'key' => 'additional_facility',
            ],
            [
                'title' => ['uz' => 'Darvozalar soni', 'ru' => 'Количество ворот', 'uzc' => 'Number of gates'],
                'type' => 'number',
                'category_ids' => [3, 4],
                'values' => [],
                'viewType' => AttributeCategoryDealType::TYPE_MAIN,
                'key' => 'gate_count',
            ],
            [
                'title' => ['uz' => 'Qurilish uslubi', 'ru' => 'Стиль строительства', 'uzc' => 'Construction style'],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4],
                'values' => [
                    ['uz' => 'Klassik', 'ru' => 'Классический', 'uzc' => 'Classic'],
                    ['uz' => 'Zamonaviy', 'ru' => 'Современный', 'uzc' => 'Modern'],
                    ['uz' => 'Minimalizm', 'ru' => 'Минимализм', 'uzc' => 'Minimalism'],
                    ['uz' => 'Boshqa', 'ru' => 'Другое', 'uzc' => 'Other'],
                ],
                'viewType' => AttributeCategoryDealType::TYPE_MAIN,
                'key' => 'building_style',
            ],
            [
                'title' => ['uz' => 'Uy planirovkasi', 'ru' => 'Планировка дома', 'uzc' => 'House planning'],
                'type' => 'checkbox',
                'category_ids' => [2, 3, 4],
                'values' => [
                    ['uz' => 'Ochiq planirovka', 'ru' => 'Открытая планировка', 'uzc' => 'Open plan'],
                    ['uz' => 'Yopiq planirovka', 'ru' => 'Закрытая планировка', 'uzc' => 'Closed plan'],
                    ['uz' => 'Aralash planirovka', 'ru' => 'Смешанная планировка', 'uzc' => 'Mixed plan'],
                    ['uz' => 'Kvadrat shakl', 'ru' => 'Квадратная форма', 'uzc' => 'Square shape'],
                    ['uz' => 'Koridorli', 'ru' => 'Коридорная', 'uzc' => 'Corridor'],
                    ['uz' => 'Markaziy zal', 'ru' => 'Центральная комната', 'uzc' => 'Central room'],
                    ['uz' => 'L-shakl', 'ru' => 'L-форма', 'uzc' => 'L-shape'],
                    ['uz' => 'Bir qavatli', 'ru' => 'Однокомнатная', 'uzc' => 'One-bedroom flat'],
                    ['uz' => 'Ikki qavatli', 'ru' => 'Двухкомнатная', 'uzc' => 'Two-bedroom flat'],
                    ['uz' => 'Mansardli', 'ru' => 'Мансардная', 'uzc' => 'Mansard'],
                    ['uz' => 'Podval bilan', 'ru' => 'С подвалом', 'uzc' => 'With basement'],
                    ['uz' => 'Balkon / Lodjiya', 'ru' => 'Балкон / Лоджия', 'uzc' => 'Balcony / Lodjiya'],
                    ['uz' => 'Terassa', 'ru' => 'Терраса', 'uzc' => 'Terrace'],
                    ['uz' => 'Garaj bilan', 'ru' => 'С гаражом', 'uzc' => 'With garage'],
                ],
                'viewType' => AttributeCategoryDealType::TYPE_MAIN,
                'key' => 'home_plan',
            ],
            [
                'title' => ['uz' => 'Turi', 'ru' => 'Тип', 'uzc' => 'Type'],
                'type' => 'checkbox',
                'category_ids' => [4],
                'values' => [
                    ['uz' => 'Kvartira', 'ru' => 'Квартира', 'uzc' => 'Apartment'],
                    ['uz' => 'Xususiy uy', 'ru' => 'Комната', 'uzc' => 'Room'],
                    ['uz' => 'Kottej', 'ru' => 'Коттедж', 'uzc' => 'Cottage'],
                    ['uz' => 'Ofis', 'ru' => 'Офис', 'uzc' => 'Office'],
                    ['uz' => 'Savdo markazi', 'ru' => 'Торговый центр', 'uzc' => 'Trade center'],
                    ['uz' => 'Mehmonxona', 'ru' => 'Гостиница', 'uzc' => 'Guesthouse'],
                    ['uz' => 'Restoran/kafe', 'ru' => 'Ресторан/кафе', 'uzc' => 'Restaurant/cafe'],
                ],
                'viewType' => AttributeCategoryDealType::TYPE_MAIN,
                'key' => 'business_type',
            ],
        ];
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
        ];
    }
}
