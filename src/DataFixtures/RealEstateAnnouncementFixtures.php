<?php

namespace App\DataFixtures;

use App\DataFixtures\AttributeFixtures;
use App\Entity\Category;
use App\Entity\CurrencyRate;
use App\Entity\RealEstate;
use App\Entity\RealEstateAnnouncement;
use App\Entity\Service;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class RealEstateAnnouncementFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function load(ObjectManager $manager): void
    {
        foreach ($this->getData() as $item) {
            $entity = (new RealEstateAnnouncement())
                ->setImages($item['images'])
                ->setPrice($item['price'])
                ->setCurrency($item['currency'])
                ->setVideos($item['videos'])
                ->setAddress($item['address'])
                ->setLocation($item['location'])
                ->setArea($item['area'])
                ->setFloorCount($item['floorCount'])
                ->setFloor($item['floor'])
                ->setRoomCount($item['roomCount'])
                ->setLandArea($item['landArea'])
                ->setUser($this->em->getReference(User::class, $item['user']))
                ->setRealEstate($this->em->getReference(RealEstate::class, $item['realEstateId']))
                ->setCategory($this->em->getReference(Category::class, $item['category']))
                ->setService($this->em->getReference(Service::class, $item['service']))
                ->setGateCount($item['gateCount'])
                ->setBuildingMaterials($item['buildingMaterials'])
                ->setBuildingStyle($item['buildingStyle'])
                ->setBussinessType($item['bussinessType'])
                ->setDetails($item['details'])
                ->setPlanningImage($item['planningImage'])
                ->setHomeDetails($item['homeDetails'])
                ->setHomePlan($item['homePlan'])
                ->setEquipment($item['equipment'])
                ->setInfrastructures($item['infrastructures'])
                ->setSurroundingObjects($item['surroundingObjects'])
                ->setPriceOptions($item['priceOptions'])
                ->setAdditionalFacility($item['additionalFacility'])
                ->setSlug($this->generateSlug('I'))
                ->setSendModerationAt(new \DateTimeImmutable());
            $clonedEntity = clone $entity;
            $clonedEntity->setService($this->em->getReference(Service::class, 2))
                ->setSlug($this->generateSlug('S'));
            $manager->persist($entity);
            $manager->persist($clonedEntity);
        }

        $manager->flush();
    }

    public function getData(): array
    {
        return [
            [
                'images' => [
                    'main' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                    ],
                    'main_rooms' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Oshxona'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Balkon'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Mexmonxona'],
                    ],
                    'other' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                    ],
                ],
                'price' => [CurrencyRate::USD => 34_000, CurrencyRate::UZS => 34_000_000],
                'currency' => CurrencyRate::UZS,
                'videos' => [
                    ['url' => 'https://via.placeholder.com/150', 'title' => 'Obzor'],
                    ['url' => 'https://via.placeholder.com/150', 'title' => 'Oshxona'],
                ],
                'address' => [
                    'region' => 'Toshkent shahri',
                    'district' => 'Yunusobod tumani',
                    'street' => 'Yunusobod ko\'chasi',
                    'home' => '45-uy',
                    'flat' => '1-xonadon',
                ],
                'location' => [
                    'longitude' => 69.342,
                    'latitude' => 41.342,
                ],
                'area' => 100,
                'floorCount' => 3,
                'floor' => 2,
                'roomCount' => 3,
                'landArea' => null,
                'user' => 3,
                'realEstateId' => 1,
                'category' => 2,
                'service' => 1,
                'gateCount' => null,
                'buildingMaterials' => ['Keramika', "G'isht", "Gazoblok"],
                'buildingStyle' => null,
                'bussinessType' => null,
                'details' => ["1998-yil qurilgan", "Lift mavjud"],
                'planningImage' => 'https://via.placeholder.com/150',
                'homeDetails' => ["Torets", "Balkon", "Studiya"],
                'homePlan' => null,
                'equipment' => ['Remonttalab', 'mebelsiz'],
                'infrastructures' => ["Elektr ta'minoti", "Gaz ta'minoti", "Issiq suv (markazlashgan)", "Sovuq suv", "Kanalizatsiya"],
                'additionalFacility' => ["Shahsiy avtoturargoh", "Bolalar o'yingohi"],
                'surroundingObjects' => ['Maktab', 'Korzinka', 'Bog\'cha', 'Metro'],
                'priceOptions' => ['Narxi kelishiladi', 'Ipoteka', 'Nasiya savdo', 'Ayirboshlash mumkin'],
            ],
            [
                'images' => [
                    'main' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                    ],
                    'main_rooms' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Oshxona'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Balkon'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Mexmonxona'],
                    ],
                    'other' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                    ],
                ],
                'price' => [CurrencyRate::USD => 34_000, CurrencyRate::UZS => 34_000_000],
                'currency' => CurrencyRate::USD,
                'videos' => [
                    ['url' => 'https://via.placeholder.com/150', 'title' => 'Obzor'],
                    ['url' => 'https://via.placeholder.com/150', 'title' => 'Oshxona'],
                ],
                'address' => [
                    'region' => 'Toshkent shahri',
                    'district' => 'Yunusobod tumani',
                    'street' => 'Yunusobod ko\'chasi',
                    'home' => '45-uy',
                    'flat' => '1-xonadon',
                ],
                'location' => [
                    'longitude' => 69.342,
                    'latitude' => 41.342,
                ],
                'area' => 78,
                'floor' => null,
                'floorCount' => 2,
                'roomCount' => 3,
                'landArea' => 100,
                'user' => 3,
                'realEstateId' => 2,
                'category' => 3,
                'service' => 1,
                'gateCount' => 1,
                'buildingMaterials' => ['Keramika', "G'isht", "Gazoblok"],
                'buildingStyle' => ['Klassik', 'Modern'],
                'bussinessType' => null,
                'details' => null,
                'planningImage' => 'https://via.placeholder.com/150',
                'homeDetails' => ["1998-yil qurilgan", "Lift mavjud"],
                'homePlan' => ["2 ta mehmonxona", "1 ta oshxona", "1 ta balkon", "1 ta torets"],
                'equipment' => ['Remonttalab', 'mebelsiz'],
                'infrastructures' => ["Elektr ta'minoti", "Gaz ta'minoti", "Issiq suv (markazlashgan)", "Sovuq suv", "Kanalizatsiya"],
                'additionalFacility' => ["Shahsiy avtoturargoh", "Bolalar o'yingohi"],
                'surroundingObjects' => ['Maktab', 'Korzinka'],
                'priceOptions' => ['Narxi kelishiladi', 'Ipoteka', 'Nasiya savdo', 'Ayirboshlash mumkin'],
            ],
            [
                'images' => [
                    'main' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                    ],
                    'main_rooms' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Oshxona'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Balkon'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Mexmonxona'],
                    ],
                    'other' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                    ],
                ],
                'price' => [CurrencyRate::USD => 34_000, CurrencyRate::UZS => 34_000_000],
                'currency' => CurrencyRate::UZS,
                'videos' => [
                    ['url' => 'https://via.placeholder.com/150', 'title' => 'Obzor'],
                    ['url' => 'https://via.placeholder.com/150', 'title' => 'Oshxona'],
                ],
                'address' => [
                    'region' => 'Toshkent shahri',
                    'district' => 'Yunusobod tumani',
                    'street' => 'Yunusobod ko\'chasi',
                    'home' => '45-uy',
                    'flat' => '1-xonadon',
                ],
                'location' => [
                    'longitude' => 69.342,
                    'latitude' => 41.342,
                ],
                'area' => 100,
                'floor' => null,
                'floorCount' => 3,
                'roomCount' => 3,
                'landArea' => 100,
                'user' => 3,
                'realEstateId' => 1,
                'category' => 4,
                'service' => 1,
                'gateCount' => 1,
                'buildingMaterials' => ['Keramika', "G'isht", "Gazoblok"],
                'bussinessType' => 'Ofis',
                'buildingStyle' => null,
                'details' => null,
                'planningImage' => 'https://via.placeholder.com/150',
                'homeDetails' => ["1998-yil qurilgan", "Lift mavjud"],
                'homePlan' => ["2 ta xojatxona"],
                'equipment' => ['Remonttalab', 'mebelsiz'],
                'infrastructures' => ["Elektr ta'minoti", "Gaz ta'minoti", "Issiq suv (markazlashgan)", "Sovuq suv", "Kanalizatsiya"],
                'additionalFacility' => ["Shahsiy avtoturargoh", "Bolalar o'yingohi"],
                'surroundingObjects' => ['Maktab', 'Korzinka', 'Bog\'cha', 'Metro'],
                'priceOptions' => ['Narxi kelishiladi', 'Ipoteka', 'Nasiya savdo', 'Ayirboshlash mumkin'],
            ],
            [
                'images' => [
                    'main' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                    ],
                    'other' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                    ],
                ],
                'price' => [CurrencyRate::USD => 34_000, CurrencyRate::UZS => 34_000_000],
                'currency' => CurrencyRate::USD,
                'videos' => null,
                'address' => [
                    'region' => 'Toshkent shahri',
                    'district' => 'Yunusobod tumani',
                    'street' => 'Yunusobod ko\'chasi',
                    'home' => '45-uy',
                    'flat' => '1-xonadon',
                ],
                'location' => [
                    'longitude' => 69.342,
                    'latitude' => 41.342,
                ],
                'area' => 100,
                'floor' => null,
                'floorCount' => null,
                'roomCount' => null,
                'landArea' => 100,
                'user' => 3,
                'realEstateId' => 2,
                'category' => 5,
                'service' => 1,
                'gateCount' => null,
                'buildingMaterials' => null,
                'buildingStyle' => null,
                'bussinessType' => null,
                'details' => ["1-liniya"],
                'planningImage' => null,
                'homeDetails' => ["Kadastiri toza"],
                'homePlan' => null,
                'equipment' => null,
                'infrastructures' => ["Elektr ta'minoti", "Sovuq suv"],
                'additionalFacility' => null,
                'surroundingObjects' => ['Maktab'],
                'priceOptions' => ['Narxi kelishiladi', 'Boshqa', 'Nasiya savdo', 'Ayirboshlash mumkin'],
            ],
            [
                'images' => [
                    'main' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                    ],
                    'other' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                        ['url' => 'https://via.placeholder.com/150', 'title' => 'Rasm nomi'],
                    ],
                ],
                'price' => [CurrencyRate::USD => 34_000, CurrencyRate::UZS => 34_000_000],
                'currency' => CurrencyRate::UZS,
                'videos' => null,
                'address' => [
                    'region' => 'Toshkent shahri',
                    'district' => 'Yunusobod tumani',
                    'street' => 'Yunusobod ko\'chasi',
                    'home' => '45-uy',
                    'flat' => '1-xonadon',
                ],
                'location' => [
                    'longitude' => 69.342,
                    'latitude' => 41.342,
                ],
                'area' => null,
                'floor' => null,
                'floorCount' => null,
                'roomCount' => null,
                'landArea' => 100,
                'user' => 3,
                'realEstateId' => 1,
                'category' => 6,
                'service' => 1,
                'gateCount' => null,
                'buildingMaterials' => null,
                'buildingStyle' => null,
                'bussinessType' => null,
                'details' => ["Kadastiri toza"],
                'planningImage' => null,
                'homeDetails' => null,
                'homePlan' => null,
                'equipment' => null,
                'infrastructures' => null,
                'additionalFacility' => null,
                'surroundingObjects' => ['Maktab'],
                'priceOptions' => ['Narxi kelishiladi', 'Boshqa', 'Nasiya savdo', 'Ayirboshlash mumkin'],
            ],
        ];
    }

    private function generateSlug(string $key = 'I'): string
    {
        return 'M' . $key . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);
    }

    public function getDependencies(): array
    {
        return [
            RealEstateFixtures::class,
            AttributeFixtures::class,
        ];
    }
}
