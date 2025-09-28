<?php

namespace App\DataFixtures;

use App\Entity\Attribute;
use App\Entity\AttributeCategoryDealType;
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
                    ->setIsRequired($attribute['isRequired'])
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
                    ->setIsRequired($attribute['isRequired'])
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
                'values' => [['title' => 30, 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 1,
                'hasOtherField' => false,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Turar joy qavatligi', 'ru' => 'Количество этажей', 'uzc' => 'Турар жой қаватлиги'],
                'key' => 'floor_count',
                'type' => InputType::NUMBER,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => [['title' => 30, 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 2,
                'hasOtherField' => false,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Xonalar soni', 'ru' => 'Количество комнат', 'uzc' => 'Хоналар сони'],
                'key' => 'room_count',
                'type' => InputType::NUMBER,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => [['title' => 20, 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 3,
                'hasOtherField' => false,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Qurilish tafsilotlari', 'ru' => 'Материалы строительства', 'uzc' => 'Қурилиш тафсилотлари'],
                'key' => 'building_materials',
                'type' => InputType::RADIO,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => [['title' => "G'ishtli", 'is_active' => true], ['title' => 'Beton', 'is_active' => true], ['title' => 'Gazoblok', 'is_active' => true], ['title' => 'Panelli beton (lego panellar)', 'is_active' => true], ['title' => 'Boshqa', 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 4,
                'hasOtherField' => true,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Xonadon tafsilotlari', 'ru' => 'Основные характеристики', 'uzc' => 'Хонадон тафсилотлари'],
                'key' => 'home_details',
                'type' => InputType::CHECKBOX,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => [['title' => 'Torets', 'is_active' => true], ['title' => 'Balkon', 'is_active' => true], ['title' => 'Studiya', 'is_active' => true], ['title' => 'Kladovka', 'is_active' => true], ['title' => 'Mansarda', 'is_active' => true], ['title' => "Yerto'la", 'is_active' => true], ['title' => "Boshqa", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 1,
                'hasOtherField' => false,
                'isRequired' => false
            ],
            [
                'title' => ['uz' => "Ta'miri va jihozlari", 'ru' => 'Ремонт и оборудование', 'uzc' => 'Таъмири ва жиҳозлари'],
                'key' => 'equipment',
                'type' => InputType::CHECKBOX,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Zamonaviy ta'mir", 'is_active' => true], ['title' => "Toza ta'mir", 'is_active' => true], ['title' => "Ta'mirtalab", 'is_active' => true], ['title' => "Ta'mirlangan", 'is_active' => true], ['title' => "Korobka xolatida", 'is_active' => true], ['title' => "Mebellangan", 'is_active' => true], ['title' => "Boshqa", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 2,
                'hasOtherField' => true,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Infratuzilma', 'ru' => 'Инфраструктура', 'uzc' => 'Инфратузилма'],
                'key' => 'infrastructures',
                'type' => InputType::CHECKBOX,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Elektr ta'minoti", 'is_active' => true], ['title' => "Gaz ta'minoti", 'is_active' => true], ['title' => "Sovuq suv", 'is_active' => true], ['title' => "Issiq suv (markazlashgan)", 'is_active' => true], ['title' => "Isiq suv (avtonom)", 'is_active' => true], ['title' => "Isitish tizimi (markazlashagan)", 'is_active' => true], ['title' => "Isitish tizimi (avtonom)", 'is_active' => true], ['title' => "Kanalizatsiya", 'is_active' => true], ['title' => "Internet", 'is_active' => true], ['title' => "Shahar telefoni", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 3,
                'hasOtherField' => false,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => "Qo'shimcha qulayliklar", 'ru' => 'Дополнительные удобства', 'uzc' => 'Additional comforts'],
                'key' => 'additional_facility',
                'type' => InputType::CHECKBOX,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Umumiy avtoturargoh", "is_active" => true], ['title' => "Shahsiy avtoturargoh", "is_active" => true], ['title' => "Bog'", "is_active" => true], ['title' => "Bolalar o'yingohi", "is_active" => true], ['title' => "Boshqa", "is_active" => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 4,
                'hasOtherField' => true,
                'isRequired' => false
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
                'isRequired' => true
            ],
            [
                'title' => ['uz' => "Qo'shimcha shartlar", 'ru' => 'Дополнительные условия', 'uzc' => 'Қўшимча шартлар'],
                'key' => 'price_options',
                'type' => InputType::CHECKBOX,
                'category_id' => 2,
                'dealType' => DealType::SALE,
                'values' => [['title' => 'Narx kelishiladi', 'is_active' => true], ['title' => 'Ayirboshlash mavjud', 'is_active' => true], ['title' => 'Nasiya savdo orqali', 'is_active' => true], ['title' => 'Ipoteka', 'is_active' => true], ['title' => 'Boshqa', 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_PRICE,
                'position' => 1,
                'hasOtherField' => true,
                'isRequired' => false
            ],

            [
                'title' => ['uz' => 'Individual turar joy qavatligi', 'ru' => 'Количество этажей', 'uzc' => 'Индивидуал турар-жой қаватлиги'],
                'key' => 'floor_count',
                'type' => InputType::NUMBER,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => [['title' => 5, 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 1,
                'hasOtherField' => false,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Xonalar soni', 'ru' => 'Количество комнат', 'uzc' => 'Хоналар сони'],
                'key' => 'room_count',
                'type' => InputType::NUMBER,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => [['title' => 20, 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 2,
                'hasOtherField' => false,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Qurilish tafsilotlari', 'ru' => 'Материалы строительства', 'uzc' => 'Қурилиш тафсилотлари'],
                'key' => 'building_materials',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => [['title' => "G'ishtli", "is_active" => true], ['title' => "Beton", "is_active" => true], ['title' => "Gazoblok", "is_active" => true], ['title' => "Panelli beton (lego panellar)", "is_active" => true], ['title' => "Boshqa", "is_active" => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 3,
                'hasOtherField' => true,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Qurilgan stili', 'ru' => 'Стиль строительства', 'uzc' => 'Қурилган стили'],
                'key' => 'building_style',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Hi Tech", "is_active" => true], ['title' => "Milliy", "is_active" => true], ['title' => "Klassika", "is_active" => true], ['title' => "Boshqa", "is_active" => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 4,
                'hasOtherField' => true,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Individual turar joy tafsilotlari', 'ru' => 'Индивидуальные детали размещения', 'uzc' => 'Индивидуал турар жой тафсилотлари'],
                'key' => 'home_details',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Uglovoy", "is_active" => true], ['title' => "1-liniya", "is_active" => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 1,
                'hasOtherField' => true,
                'isRequired' => false
            ],
            [
                'title' => ['uz' => "Ta'miri va jihozlari", 'ru' => 'Ремонт и оборудование', 'uzc' => 'Таъмири ва жиҳозлари'],
                'key' => 'equipment',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Zamonaviy ta'mir", "is_active" => true], ['title' => "Toza ta'mir", "is_active" => true], ['title' => "Ta'mirtalab", "is_active" => true], ['title' => "Ta'mirlangan", "is_active" => true], ['title' => "Korobka xolatida", "is_active" => true], ['title' => "Mebellangan", "is_active" => true], ['title' => "Boshqa", "is_active" => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 2,
                'hasOtherField' => true,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Infratuzilma', 'ru' => 'Инфраструктура', 'uzc' => 'Инфратузилма'],
                'key' => 'infrastructures',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Elektr ta'minoti", "is_active" => true], ['title' => "Gaz ta'minoti", "is_active" => true], ['title' => "Sovuq suv", "is_active" => true], ['title' => "Issiq suv (markazlashgan)", "is_active" => true], ['title' => "Isiq suv (avtonom)", "is_active" => true], ['title' => "Isitish tizimi (markazlashagan)", "is_active" => true], ['title' => "Isitish tizimi (avtonom)", "is_active" => true], ['title' => "Kanalizatsiya", "is_active" => true], ['title' => "Internet", "is_active" => true], ['title' => "Shahar telefoni", "is_active" => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 3,
                'hasOtherField' => false,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => "Qo'shimcha qulayliklar", 'ru' => 'Дополнительные удобства', 'uzc' => 'Additional comforts'],
                'key' => 'additional_facility',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Umumiy avtoturargoh", "is_active" => true], ['title' => "Shahsiy avtoturargoh", "is_active" => true], ['title' => "Bog'", "is_active" => true], ['title' => "Bolalar o'yingohi", "is_active" => true], ['title' => "Basseyn", "is_active" => true], ['title' => "Sauna", "is_active" => true], ['title' => "Tashqi oshxona", "is_active" => true], ['title' => "So'ri (naves)", "is_active" => true], ['title' => "Veranda (Besedka)", "is_active" => true], ['title' => "Boshqa", "is_active" => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 4,
                'hasOtherField' => true,
                'isRequired' => false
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
                'isRequired' => true
            ],
            [
                'title' => ['uz' => "Qo'shimcha shartlar", 'ru' => 'Дополнительные условия', 'uzc' => 'Қўшимча шартлар'],
                'key' => 'price_options',
                'type' => InputType::CHECKBOX,
                'category_id' => 3,
                'dealType' => DealType::SALE,
                'values' => [['title' => 'Narx kelishiladi', 'is_active' => true], ['title' => 'Ayirboshlash mavjud', 'is_active' => true], ['title' => 'Nasiya savdo orqali', 'is_active' => true], ['title' => 'Ipoteka', 'is_active' => true], ['title' => 'Boshqa', 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_PRICE,
                'position' => 1,
                'hasOtherField' => true,
                'isRequired' => false
            ],

            [
                'title' => ['uz' => 'Noturar joy qavatligi', 'ru' => 'Количество этажей', 'uzc' => 'Нотурар жой қаватлиги'],
                'key' => 'floor_count',
                'type' => InputType::NUMBER,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => [['title' => 5, 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 1,
                'hasOtherField' => false,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Xonalar soni', 'ru' => 'Количество комнат', 'uzc' => 'Хоналар сони'],
                'key' => 'room_count',
                'type' => InputType::NUMBER,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => [['title' => 20, 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 2,
                'hasOtherField' => false,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Qurilish tafsilotlari', 'ru' => 'Материалы строительства', 'uzc' => 'Қурилиш тафсилотлари'],
                'key' => 'building_materials',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => [['title' => "G'ishtli", 'is_active' => true], ['title' => "Beton", 'is_active' => true], ['title' => "Gazoblok", 'is_active' => true], ['title' => "Panelli beton (lego panellar)", 'is_active' => true], ['title' => "Boshqa", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 3,
                'hasOtherField' => true,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Biznes ixtisosligi', 'ru' => 'Бизнес-сектор', 'uzc' => 'Бизнес ихтисослиги'],
                'key' => 'business_type',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Biznes-markaz", 'is_active' => true], ['title' => "Ofis", 'is_active' => true], ['title' => "Umumiy ovqatlanish", 'is_active' => true], ['title' => "Xizmat ko'rsatish", 'is_active' => true], ['title' => "Savdo", 'is_active' => true], ['title' => "Ishlab chiqarish", 'is_active' => true], ['title' => "Mehmonxona/dam olish maskani", 'is_active' => true], ['title' => "Ferma/parnik", 'is_active' => true], ['title' => "Boshqa", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_MAIN,
                'position' => 4,
                'hasOtherField' => true,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => "Noturar joy tafsilotlari", 'ru' => 'Подробности о нестационарном жилье', 'uzc' => 'Нотурар жой тафсилотлари'],
                'key' => 'home_details',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Uglovoy", 'is_active' => true], ['title' => "1-liniya", 'is_active' => true], ['title' => "Lift mavjud", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 1,
                'hasOtherField' => true,
                'isRequired' => false
            ],
            [
                'title' => ['uz' => "Ta'miri va jihozlari", 'ru' => 'Ремонт и оборудование', 'uzc' => 'Таъмири ва жиҳозлари'],
                'key' => 'equipment',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Zamonaviy ta'mir", 'is_active' => true], ['title' => "Toza ta'mir", 'is_active' => true], ['title' => "Ta'mirtalab", 'is_active' => true], ['title' => "Ta'mirlangan", 'is_active' => true], ['title' => "Korobka xolatida", 'is_active' => true], ['title' => "Mebellangan", 'is_active' => true], ['title' => "Boshqa", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 2,
                'hasOtherField' => true,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => 'Infratuzilma', 'ru' => 'Инфраструктура', 'uzc' => 'Инфратузилма'],
                'key' => 'infrastructures',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Elektr ta'minoti", 'is_active' => true], ['title' => "Gaz ta'minoti", 'is_active' => true], ['title' => 'Sovuq suv', 'is_active' => true], ['title' => 'Issiq suv (markazlashgan)', 'is_active' => true], ['title' => 'Isiq suv (avtonom)', 'is_active' => true], ['title' => "Isitish tizimi (markazlashagan)", 'is_active' => true], ['title' => "Isitish tizimi (avtonom)", 'is_active' => true], ['title' => 'Kanalizatsiya', 'is_active' => true], ['title' => "Internet", 'is_active' => true], ['title' => "Shahar telefoni", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 3,
                'hasOtherField' => false,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => "Qo'shimcha qulayliklar", 'ru' => 'Дополнительные удобства', 'uzc' => 'Additional comforts'],
                'key' => 'additional_facility',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Umumiy avtoturargoh", 'is_active' => true], ['title' => "Shahsiy avtoturargoh", 'is_active' => true], ['title' => "Bog'", 'is_active' => true], ['title' => "Boshqa", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 4,
                'hasOtherField' => true,
                'isRequired' => false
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
                'isRequired' => true
            ],
            [
                'title' => ['uz' => "Qo'shimcha shartlar", 'ru' => 'Дополнительные условия', 'uzc' => 'Қўшимча шартлар'],
                'key' => 'price_options',
                'type' => InputType::CHECKBOX,
                'category_id' => 4,
                'dealType' => DealType::SALE,
                'values' => [['title' => 'Narx kelishiladi', 'is_active' => true], ['title' => 'Ayirboshlash mavjud', 'is_active' => true], ['title' => 'Nasiya savdo orqali', 'is_active' => true], ['title' => 'Ipoteka', 'is_active' => true], ['title' => 'Boshqa', 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_PRICE,
                'position' => 1,
                'hasOtherField' => true,
                'isRequired' => false
            ],


            [
                'title' => ['uz' => "Bo'sh yer tafsilotlari", 'ru' => 'Подробная информация о пустующих землях', 'uzc' => 'Бўш ер тафсилотлари'],
                'key' => 'home_details',
                'type' => InputType::CHECKBOX,
                'category_id' => 5,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Uglovoy", 'is_active' => true], ['title' => "1-liniya", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 1,
                'hasOtherField' => true,
                'isRequired' => false
            ],
            [
                'title' => ['uz' => 'Infratuzilma', 'ru' => 'Инфраструктура', 'uzc' => 'Инфратузилма'],
                'key' => 'infrastructures',
                'type' => InputType::CHECKBOX,
                'category_id' => 5,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Elektr ta'minoti", 'is_active' => true], ['title' => "Gaz ta'minoti", 'is_active' => true], ['title' => 'Sovuq suv', 'is_active' => true], ['title' => 'Issiq suv (markazlashgan)', 'is_active' => true], ['title' => 'Isiq suv (avtonom)', 'is_active' => true], ['title' => "Isitish tizimi (markazlashagan)", 'is_active' => true], ['title' => "Isitish tizimi (avtonom)", 'is_active' => true], ['title' => 'Kanalizatsiya', 'is_active' => true], ['title' => "Internet", 'is_active' => true], ['title' => "Shahar telefoni", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 2,
                'hasOtherField' => false,
                'isRequired' => true
            ],
            [
                'title' => ['uz' => "Qo'shimcha qulayliklar", 'ru' => 'Дополнительные удобства', 'uzc' => 'Additional comforts'],
                'key' => 'additional_facility',
                'type' => InputType::CHECKBOX,
                'category_id' => 5,
                'dealType' => DealType::SALE,
                'values' => [['title' => "Umumiy avtoturargoh", 'is_active' => true], ['title' => "Shahsiy avtoturargoh", 'is_active' => true], ['title' => "Bog'", 'is_active' => true], ['title' => "Boshqa", 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_ADDITIONAL,
                'position' => 3,
                'hasOtherField' => true,
                'isRequired' => false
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
                'isRequired' => true
            ],
            [
                'title' => ['uz' => "Qo'shimcha shartlar", 'ru' => 'Дополнительные условия', 'uzc' => 'Қўшимча шартлар'],
                'key' => 'price_options',
                'type' => InputType::CHECKBOX,
                'category_id' => 5,
                'dealType' => DealType::SALE,
                'values' => [['title' => 'Narx kelishiladi', 'is_active' => true], ['title' => 'Ayirboshlash mavjud', 'is_active' => true], ['title' => 'Nasiya savdo orqali', 'is_active' => true], ['title' => 'Boshqa', 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_PRICE,
                'position' => 1,
                'hasOtherField' => true,
                'isRequired' => false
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
                'isRequired' => true
            ],
            [
                'title' => ['uz' => "Qo'shimcha shartlar", 'ru' => 'Дополнительные условия', 'uzc' => 'Қўшимча шартлар'],
                'key' => 'price_options',
                'type' => InputType::CHECKBOX,
                'category_id' => 6,
                'dealType' => DealType::SALE,
                'values' => [['title' => 'Narx kelishiladi', 'is_active' => true], ['title' => 'Ayirboshlash mavjud', 'is_active' => true], ['title' => 'Nasiya savdo orqali', 'is_active' => true], ['title' => 'Boshqa', 'is_active' => true]],
                'viewType' => AttributeCategoryDealType::VIEW_TYPE_PRICE,
                'position' => 1,
                'hasOtherField' => true,
                'isRequired' => false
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
