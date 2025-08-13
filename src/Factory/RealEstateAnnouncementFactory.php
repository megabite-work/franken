<?php

namespace App\Factory;

use App\Entity\Announcement;
use App\Entity\CurrencyRate;
use App\Entity\RealEstateAnnouncement;
use App\Enum\DealType;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class RealEstateAnnouncementFactory extends PersistentProxyObjectFactory
{
    public static function class(): string
    {
        return RealEstateAnnouncement::class;
    }

    protected function defaults(): array
    {
        $faker = self::faker();
        $dealType = $faker->randomElement(DealType::cases());
        $subtypes = ['main', 'room', 'other'];
        $buildingMaterials = ['Keramika', "G'isht", 'Gazoblok', 'Beton', 'Boshqa', 'Shlakoblok'];
        $buildingStyle = ['Klassik', 'Zamonaviy', 'Minimalizm', 'Boshqa'];
        $bussinessType = ['Kvartira', 'Xususiy uy', 'Kottej', 'Ofis', 'Savdo markazi', 'Mehmonxona', 'Restoran/kafe'];
        $homeDetails = ['Torets', 'Burchak', 'Podval', 'Oshxona', 'Yotoqxona', 'Bolalar xonasi', 'Zal', 'Kirish xonasi', 'Boshqa'];
        $homePlan = ['Ochiq planirovka', 'Yopiq planirovka', 'Aralash planirovka', 'Kvadrat shakl', 'Koridorli', 'Markaziy zal', 'L-shakl', 'Bir qavatli', 'Ikki qavatli', 'Mansardli', 'Podval bilan', 'Balkon / Lodjiya', 'Terassa', 'Garaj bilan'];
        $equipment = ["Yaqinda ta'mirlangan", 'Yashash uchun tayyor', 'Mebel bilan', 'Boshqa'];
        $infrastructures = ['Elektr energiyasi', 'Gaz', 'Suv', 'Kanalizatsiya', 'Internet', 'Telefon aloqa'];
        $additionalFacility = ['Balkon', 'Lifti bor', 'Konditsioner', 'Mebelli', 'Yopiq hovli'];
        $surroundingObjects = ['Avtoturargoh', "Suv qudug'i", 'Yashil maydon', 'Bozor', 'Bolalar maydoni', 'Sport maydoni', 'Boshqa'];
        $priceOptions = ['Narxi kelishiladi', 'Ayirboshlash mumkin', 'Nasiya savdo orqali', 'Ipoteka'];

        return [
            'images' => array_map(
                fn() => [
                    'url' => $faker->imageUrl(150, 150, 'house', true),
                    'title' => $faker->boolean(70) ? $faker->word() : '',
                    'subtype' => $faker->randomElement($subtypes),
                ],
                range(1, $faker->numberBetween(3, 9))
            ),
            'videos' => array_map(
                fn() => [
                    'url' => $faker->imageUrl(150, 150, 'house', true),
                    'title' => $faker->boolean(70) ? $faker->word() : '',
                    'subtype' => $faker->randomElement($subtypes),
                ],
                range(1, $faker->numberBetween(3, 9))
            ),
            'price' => [CurrencyRate::USD => $faker->randomFloat(2, 0, 1000), CurrencyRate::UZS => $faker->randomFloat(2, 0, 1000000)],
            'currency' => $faker->randomElement(CurrencyRate::CURRENCY_TYPES),
            'address' => [
                'region' => $faker->country(),
                'district' => $faker->city(),
                'street' => $faker->streetName(),
                'home' => $faker->buildingNumber(),
            ],
            'location' => [
                'longitude' => $faker->longitude(),
                'latitude' => $faker->latitude(),
            ],
            'area' => $faker->randomFloat(2, 0, 100),
            'landArea' => $faker->boolean(70) ? $faker->randomFloat(2, 0, 100) : null,
            'floorCount' => $faker->randomDigit(),
            'floor' => $faker->randomDigit(),
            'roomCount' => $faker->randomDigit(),
            'user' => null,
            'realEstate' => null,
            'category' => null,
            'status' => $faker->randomElement([Announcement::STATUS_CREATED, Announcement::STATUS_SENT_TO_MODERATION]),
            'gateCount' => $faker->randomDigit(),
            'buildingMaterials' => array_map(fn() => $faker->randomElement($buildingMaterials), range(1, $faker->numberBetween(3, 9))),
            'buildingStyle' => array_map(fn() => $faker->randomElement($buildingStyle), range(1, $faker->numberBetween(1, 2))),
            'bussinessType' => $faker->randomElement($bussinessType),
            'details' => array_map(fn() => $faker->word(), range(1, $faker->numberBetween(3, 9))),
            'planningImage' => $faker->boolean(70) ? $faker->imageUrl(150, 150, 'house', true) : null,
            'homeDetails' => array_map(fn() => $faker->randomElement($homeDetails), range(1, $faker->numberBetween(3, 9))),
            'homePlan' => array_map(fn() => $faker->randomElement($homePlan), range(1, $faker->numberBetween(2, 6))),
            'equipment' => array_map(fn() => $faker->randomElement($equipment), range(1, $faker->numberBetween(1, 2))),
            'infrastructures' => array_map(fn() => $faker->randomElement($infrastructures), range(1, $faker->numberBetween(2, 6))),
            'additionalFacility' => array_map(fn() => $faker->randomElement($additionalFacility), range(1, $faker->numberBetween(2, 6))),
            'surroundingObjects' => array_map(fn() => $faker->randomElement($surroundingObjects), range(1, $faker->numberBetween(1, 3))),
            'priceOptions' => array_map(fn() => $faker->randomElement($priceOptions), range(1, $faker->numberBetween(1, 3))),
            'dealType' => $dealType,
            'slug' => $dealType,
            'sendModerationAt' => $faker->boolean(70) ? self::faker()->dateTime() : null,
            'createdAt' => self::faker()->dateTime(),
            'updatedAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this;
    }
}
