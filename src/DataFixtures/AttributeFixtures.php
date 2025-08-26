<?php

namespace App\DataFixtures;

use App\Entity\Attribute;
use App\Entity\AttributeCategoryDealType;
use App\Entity\AttributeValue;
use App\Entity\Category;
use App\Enum\DealType;
use App\Enum\InputType;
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
                ->setKey($attribute['key']);
            $manager->persist($attributeEntity);

            $category = $this->em->getReference(Category::class, $attribute['category_id']);
            $manager->persist(
                (new AttributeCategoryDealType())
                    ->setCategory($category)
                    ->setDealType($attribute['dealType'])
                    ->setAttribute($attributeEntity)
                    ->setPosition($attribute['position'])
                    ->setViewType($attribute['viewType'])
                    ->setType($attribute['type'])
                    ->setIsActive(true)
                    ->setValues($attribute['values'])
                    ->setHasOtherField($attribute['hasOtherField'])
            );
            $manager->persist(
                (new AttributeCategoryDealType())
                    ->setCategory($category)
                    ->setDealType(DealType::RENT)
                    ->setAttribute($attributeEntity)
                    ->setPosition($attribute['position'])
                    ->setViewType($attribute['viewType'])
                    ->setType($attribute['type'])
                    ->setIsActive(true)
                    ->setValues($attribute['values'])
                    ->setHasOtherField($attribute['hasOtherField'])
            );
        }

        $manager->flush();
    }

    public function getAttributes(): array
    {
        return [
            [
                'title' => ['uz' => 'Xonadon qavati', 'ru' => 'Номер этажа', 'uzc' => 'Хонадон қавати'],
                'key' => 'floor',
                'type' => InputType::NUMBER,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => [30],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 1,
                'hasOtherField' => false,
            ],
            [
                'title' => ['uz' => 'Turar joy qavatligi', 'ru' => 'Количество этажей', 'uzc' => 'Турар жой қаватлиги'],
                'key' => 'floor_count',
                'type' => InputType::NUMBER,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => [30],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 2,
                'hasOtherField' => false,
            ],
            [
                'title' => ['uz' => 'Xonalar soni', 'ru' => 'Количество комнат', 'uzc' => 'Хоналар сони'],
                'key' => 'room_count',
                'type' => InputType::NUMBER,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => [20],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 3,
                'hasOtherField' => false,
            ],
            [
                'title' => ['uz' => 'Qurilish tafsilotlari', 'ru' => 'Материалы строительства', 'uzc' => 'Қурилиш тафсилотлари'],
                'key' => 'building_materials',
                'type' => InputType::RADIO,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => ["G'ishtli", 'Beton', 'Gazoblok', "Panelli beton (lego panellar)", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 4,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Xonadon tafsilotlari', 'ru' => 'Основные характеристики', 'uzc' => 'Хонадон тафсилотлари'],
                'key' => 'home_details',
                'type' => InputType::CHECKBOX,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => ['Torets', 'Balkon', 'Studiya', 'Kladovka', 'Mansarda', "Yerto'la", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 1,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => "Ta'miri va jihozlari", 'ru' => 'Ремонт и оборудование', 'uzc' => 'Таъмири ва жиҳозлари'],
                'key' => 'equipment',
                'type' => InputType::CHECKBOX,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => ["Zamonaviy ta'mir", "Toza ta'mir", "Ta'mirtalab", "Ta'mirlangan", "Korobka xolatida", "Mebellangan", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 2,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Infratuzilma', 'ru' => 'Инфраструктура', 'uzc' => 'Инфратузилма'],
                'key' => 'infrastructures',
                'type' => InputType::CHECKBOX,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => ["Elektr ta'minoti", "Gaz ta'minoti", 'Sovuq suv', 'Issiq suv (markazlashgan)', 'Isiq suv (avtonom)', "Isitish tizimi (markazlashagan)", "Isitish tizimi (avtonom)", 'Kanalizatsiya', "Internet", "Shahar telefoni"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 3,
                'hasOtherField' => false,
            ],
            [
                'title' => ['uz' => "Qo'shimcha qulayliklar", 'ru' => 'Дополнительные удобства', 'uzc' => 'Additional comforts'],
                'key' => 'additional_facility',
                'type' => InputType::CHECKBOX,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => ["Umumiy avtoturargoh", "Shahsiy avtoturargoh", "Bog'", "Bolalar o'yingohi", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 4,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Yaqin obyektlar', 'ru' => 'Объекты на территории', 'uzc' => 'Яқин объектлар'],
                'key' => 'surrounding_objects',
                'type' => InputType::CHECKBOX,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => null,
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_LOCATION,
                'position' => 1,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => "Qo'shimcha shartlar", 'ru' => 'Дополнительные условия', 'uzc' => 'Қўшимча шартлар'],
                'key' => 'price_options',
                'type' => InputType::CHECKBOX,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => ['Narx kelishiladi', 'Ayirboshlash mavjud', 'Nasiya savdo orqali', 'Ipoteka', 'Boshqa'],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_PRICE,
                'position' => 1,
                'hasOtherField' => true,
            ],

            [
                'title' => ['uz' => 'Individual turar joy qavatligi', 'ru' => 'Количество этажей', 'uzc' => 'Индивидуал турар-жой қаватлиги'],
                'key' => 'floor_count',
                'type' => InputType::NUMBER,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => [5],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 1,
                'hasOtherField' => false,
            ],
            [
                'title' => ['uz' => 'Xonalar soni', 'ru' => 'Количество комнат', 'uzc' => 'Хоналар сони'],
                'key' => 'room_count',
                'type' => InputType::NUMBER,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => [20],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 2,
                'hasOtherField' => false,
            ],
            [
                'title' => ['uz' => 'Qurilish tafsilotlari', 'ru' => 'Материалы строительства', 'uzc' => 'Қурилиш тафсилотлари'],
                'key' => 'building_materials',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => ["G'ishtli", 'Beton', 'Gazoblok', "Panelli beton (lego panellar)", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 3,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Qurilgan stili', 'ru' => 'Стиль строительства', 'uzc' => 'Қурилган стили'],
                'key' => 'building_style',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => ["Hi Teh", "Milliy", "Klassika", 'Boshqa'],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 4,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Individual turar joy tafsilotlari', 'ru' => 'Индивидуальные детали размещения', 'uzc' => 'Индивидуал турар жой тафсилотлари'],
                'key' => 'home_details',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => ["Uglovoy", "1-liniya"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 1,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => "Ta'miri va jihozlari", 'ru' => 'Ремонт и оборудование', 'uzc' => 'Таъмири ва жиҳозлари'],
                'key' => 'equipment',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => ["Zamonaviy ta'mir", "Toza ta'mir", "Ta'mirtalab", "Ta'mirlangan", "Korobka xolatida", "Mebellangan", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 2,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Infratuzilma', 'ru' => 'Инфраструктура', 'uzc' => 'Инфратузилма'],
                'key' => 'infrastructures',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => ["Elektr ta'minoti", "Gaz ta'minoti", 'Sovuq suv', 'Issiq suv (markazlashgan)', 'Isiq suv (avtonom)', "Isitish tizimi (markazlashagan)", "Isitish tizimi (avtonom)", 'Kanalizatsiya', "Internet", "Shahar telefoni"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 3,
                'hasOtherField' => false,
            ],
            [
                'title' => ['uz' => "Qo'shimcha qulayliklar", 'ru' => 'Дополнительные удобства', 'uzc' => 'Additional comforts'],
                'key' => 'additional_facility',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => ["Umumiy avtoturargoh", "Shahsiy avtoturargoh", "Bog'", "Bolalar o'yingohi", "Basseyn", "Sauna", "Tashqi oshxona", "So'ri (naves)", "Veranda (Besedka)", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 4,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Yaqin obyektlar', 'ru' => 'Объекты на территории', 'uzc' => 'Яқин объектлар'],
                'key' => 'surrounding_objects',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => null,
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_LOCATION,
                'position' => 1,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => "Qo'shimcha shartlar", 'ru' => 'Дополнительные условия', 'uzc' => 'Қўшимча шартлар'],
                'key' => 'price_options',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => ['Narx kelishiladi', 'Ayirboshlash mavjud', 'Nasiya savdo orqali', 'Ipoteka', 'Boshqa'],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_PRICE,
                'position' => 1,
                'hasOtherField' => true,
            ],

            [
                'title' => ['uz' => 'Noturar joy qavatligi', 'ru' => 'Количество этажей', 'uzc' => 'Нотурар жой қаватлиги'],
                'key' => 'floor_count',
                'type' => InputType::NUMBER,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => [5],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 1,
                'hasOtherField' => false,
            ],
            [
                'title' => ['uz' => 'Xonalar soni', 'ru' => 'Количество комнат', 'uzc' => 'Хоналар сони'],
                'key' => 'room_count',
                'type' => InputType::NUMBER,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => [20],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 2,
                'hasOtherField' => false,
            ],
            [
                'title' => ['uz' => 'Qurilish tafsilotlari', 'ru' => 'Материалы строительства', 'uzc' => 'Қурилиш тафсилотлари'],
                'key' => 'building_materials',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => ["G'ishtli", 'Beton', 'Gazoblok', "Panelli beton (lego panellar)", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 3,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Biznes ixtisosligi', 'ru' => 'Бизнес-сектор', 'uzc' => 'Бизнес ихтисослиги'],
                'key' => 'business_type',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => ["Biznes-markaz", "Ofis", "Umumiy ovqatlanish", " Xizmat ko'rsatish", "Savdo", "Ishlab chiqarish", "Mehmonxona/dam olish maskani", "Ferma/parnik", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 4,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => "Noturar joy tafsilotlari", 'ru' => 'Подробности о нестационарном жилье', 'uzc' => 'Нотурар жой тафсилотлари'],
                'key' => 'home_details',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => ["Uglovoy", "1-liniya", "Lift mavjud"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 1,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => "Ta'miri va jihozlari", 'ru' => 'Ремонт и оборудование', 'uzc' => 'Таъмири ва жиҳозлари'],
                'key' => 'equipment',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => ["Zamonaviy ta'mir", "Toza ta'mir", "Ta'mirtalab", "Ta'mirlangan", "Korobka xolatida", "Mebellangan", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 2,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Infratuzilma', 'ru' => 'Инфраструктура', 'uzc' => 'Инфратузилма'],
                'key' => 'infrastructures',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => ["Elektr ta'minoti", "Gaz ta'minoti", 'Sovuq suv', 'Issiq suv (markazlashgan)', 'Isiq suv (avtonom)', "Isitish tizimi (markazlashagan)", "Isitish tizimi (avtonom)", 'Kanalizatsiya', "Internet", "Shahar telefoni"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 3,
                'hasOtherField' => false,
            ],
            [
                'title' => ['uz' => "Qo'shimcha qulayliklar", 'ru' => 'Дополнительные удобства', 'uzc' => 'Additional comforts'],
                'key' => 'additional_facility',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => ["Umumiy avtoturargoh", "Shahsiy avtoturargoh", "Bog'", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 4,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Yaqin obyektlar', 'ru' => 'Объекты на территории', 'uzc' => 'Яқин объектлар'],
                'key' => 'surrounding_objects',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => null,
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_LOCATION,
                'position' => 1,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => "Qo'shimcha shartlar", 'ru' => 'Дополнительные условия', 'uzc' => 'Қўшимча шартлар'],
                'key' => 'price_options',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => ['Narx kelishiladi', 'Ayirboshlash mavjud', 'Nasiya savdo orqali', 'Ipoteka', 'Boshqa'],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_PRICE,
                'position' => 1,
                'hasOtherField' => true,
            ],


            [
                'title' => ['uz' => "Bo'sh yer tafsilotlari", 'ru' => 'Подробная информация о пустующих землях', 'uzc' => 'Бўш ер тафсилотлари'],
                'key' => 'home_details',
                'type' => InputType::CHECKBOX,
                'category_id' => 5,
                'dealType' => DealType::SALE,
                'values' => ["Uglovoy", "1-liniya"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 1,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Infratuzilma', 'ru' => 'Инфраструктура', 'uzc' => 'Инфратузилма'],
                'key' => 'infrastructures',
                'type' => InputType::CHECKBOX,
                'category_id' => 5,
                'dealType' => DealType::SALE,
                'values' => ["Elektr ta'minoti", "Gaz ta'minoti", 'Sovuq suv', 'Issiq suv (markazlashgan)', 'Isiq suv (avtonom)', "Isitish tizimi (markazlashagan)", "Isitish tizimi (avtonom)", 'Kanalizatsiya', "Internet", "Shahar telefoni"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 2,
                'hasOtherField' => false,
            ],
            [
                'title' => ['uz' => "Qo'shimcha qulayliklar", 'ru' => 'Дополнительные удобства', 'uzc' => 'Additional comforts'],
                'key' => 'additional_facility',
                'type' => InputType::CHECKBOX,
                'category_id' => 5,
                'dealType' => DealType::SALE,
                'values' => ["Umumiy avtoturargoh", "Shahsiy avtoturargoh", "Bog'", "Boshqa"],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 3,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => 'Yaqin obyektlar', 'ru' => 'Объекты на территории', 'uzc' => 'Яқин объектлар'],
                'key' => 'surrounding_objects',
                'type' => InputType::CHECKBOX,
                'category_id' => 5,
                'dealType' => DealType::SALE,
                'values' => null,
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_LOCATION,
                'position' => 1,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => "Qo'shimcha shartlar", 'ru' => 'Дополнительные условия', 'uzc' => 'Қўшимча шартлар'],
                'key' => 'price_options',
                'type' => InputType::CHECKBOX,
                'category_id' => 5,
                'dealType' => DealType::SALE,
                'values' => ['Narx kelishiladi', 'Ayirboshlash mavjud', 'Nasiya savdo orqali', 'Boshqa'],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_PRICE,
                'position' => 1,
                'hasOtherField' => true,
            ],

            [
                'title' => ['uz' => 'Yaqin obyektlar', 'ru' => 'Объекты на территории', 'uzc' => 'Яқин объектлар'],
                'key' => 'surrounding_objects',
                'type' => InputType::CHECKBOX,
                'category_id' => 6,
                'dealType' => DealType::SALE,
                'values' => null,
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_LOCATION,
                'position' => 1,
                'hasOtherField' => true,
            ],
            [
                'title' => ['uz' => "Qo'shimcha shartlar", 'ru' => 'Дополнительные условия', 'uzc' => 'Қўшимча шартлар'],
                'key' => 'price_options',
                'type' => InputType::CHECKBOX,
                'category_id' => 6,
                'dealType' => DealType::SALE,
                'values' => ['Narx kelishiladi', 'Ayirboshlash mavjud', 'Nasiya savdo orqali', 'Boshqa'],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_PRICE,
                'position' => 1,
                'hasOtherField' => true,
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
