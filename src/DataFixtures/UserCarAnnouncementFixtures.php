<?php

namespace App\DataFixtures;

use App\DataFixtures\RealEstateAnnouncementFixtures;
use App\DataFixtures\UserCarFixtures;
use App\Entity\Category;
use App\Entity\CurrencyRate;
use App\Entity\Service;
use App\Entity\User;
use App\Entity\UserCar;
use App\Entity\UserCarAnnouncement;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class UserCarAnnouncementFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function load(ObjectManager $manager): void
    {
        foreach ($this->getData() as $item) {
            $entity = (new UserCarAnnouncement())
                ->setImages($item['images'])
                ->setPrice($item['price'])
                ->setCurrency($item['currency'])
                ->setVideos($item['videos'])
                ->setAddress($item['address'])
                ->setLocation($item['location'])
                ->setUser($this->em->getReference(User::class, $item['user']))
                ->setUserCar($this->em->getReference(UserCar::class, $item['userCarId']))
                ->setCategory($this->em->getReference(Category::class, $item['category']))
                ->setService($this->em->getReference(Service::class, $item['service']))
                ->setDetails($item['details'])
                ->setPriceOptions($item['priceOptions'])
                ->setSlug($this->generateSlug('I'))
                ->setFuelType($item['fuelType'])
                ->setEngineSize($item['engineSize'])
                ->setEngineType($item['engineType'])
                ->setTransmission($item['transmission'])
                ->setBodyType($item['bodyType'])
                ->setManufacturingYear($item['manufacturingYear'])
                ->setColor($item['color'])
                ->setState($item['state'])
                ->setDrivenKm($item['drivenKm'])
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
                ],
                'price' => [CurrencyRate::USD => 34_000, CurrencyRate::UZS => 34_000_000],
                'currency' => CurrencyRate::UZS,
                'videos' => [
                    ['url' => 'https://via.placeholder.com/150', 'title' => 'Obzor'],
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
                'user' => 3,
                'userCarId' => 1,
                'category' => 7,
                'service' => 1,
                'details' => ["1998-yil qurilgan", "Lift mavjud"],
                'priceOptions' => ['Narxi kelishiladi', 'Kredit', 'Nasiya savdo', 'Ayirboshlash mumkin'],
                'fuelType' => ['Benzin', 'Gaz'],
                'engineSize' => 1.6,
                'engineType' => 'Gibrid',
                'transmission' => 'Avtomat',
                'bodyType' => 'Sedan',
                'manufacturingYear' => 1998,
                'color' => 'Qora',
                'state' => 'Yangi',
                'drivenKm' => 50_000,
            ],
            [
                'images' => [
                    'main' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                    ],
                ],
                'price' => [CurrencyRate::USD => 34_000, CurrencyRate::UZS => 34_000_000],
                'currency' => CurrencyRate::USD,
                'videos' => [
                    ['url' => 'https://via.placeholder.com/150', 'title' => 'Obzor'],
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
                'user' => 3,
                'userCarId' => 2,
                'category' => 7,
                'service' => 1,
                'details' => ["1998-yil qurilgan", "Lift mavjud"],
                'priceOptions' => ['Narxi kelishiladi', 'Kredit', 'Nasiya savdo', 'Ayirboshlash mumkin'],
                'fuelType' => ['Benzin', 'Gaz'],
                'engineSize' => 1.6,
                'engineType' => 'Gibrid',
                'transmission' => 'Avtomat',
                'bodyType' => 'Sedan',
                'manufacturingYear' => 1998,
                'color' => 'Qora',
                'state' => 'Yangi',
                'drivenKm' => 50_000,
            ],
            [
                'images' => [
                    'main' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                    ],
                ],
                'price' => [CurrencyRate::USD => 34_000, CurrencyRate::UZS => 34_000_000],
                'currency' => CurrencyRate::USD,
                'videos' => [
                    ['url' => 'https://via.placeholder.com/150', 'title' => 'Obzor'],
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
                'user' => 3,
                'userCarId' => 1,
                'category' => 7,
                'service' => 1,
                'details' => ["1998-yil qurilgan", "Lift mavjud"],
                'priceOptions' => ['Narxi kelishiladi', 'Kredit', 'Nasiya savdo', 'Ayirboshlash mumkin'],
                'fuelType' => ['Benzin', 'Elektr'],
                'engineSize' => 1.6,
                'engineType' => 'Gibrid',
                'transmission' => 'Avtomat',
                'bodyType' => 'Sedan',
                'manufacturingYear' => 1998,
                'color' => 'Qora',
                'state' => 'Yangi',
                'drivenKm' => 50_000,
            ],
            [
                'images' => [
                    'main' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                    ],
                ],
                'price' => [CurrencyRate::USD => 34_000, CurrencyRate::UZS => 34_000_000],
                'currency' => CurrencyRate::UZS,
                'videos' => [
                    ['url' => 'https://via.placeholder.com/150', 'title' => 'Obzor'],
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
                'user' => 3,
                'userCarId' => 2,
                'category' => 2,
                'service' => 1,
                'details' => ["1998-yil qurilgan", "Lift mavjud"],
                'priceOptions' => ['Narxi kelishiladi', 'Kredit', 'Nasiya savdo', 'Ayirboshlash mumkin'],
                'fuelType' => ['Benzin', 'Gaz'],
                'engineSize' => 1.6,
                'engineType' => 'Gibrid',
                'transmission' => 'Avtomat',
                'bodyType' => 'Sedan',
                'manufacturingYear' => 1998,
                'color' => 'Qora',
                'state' => 'Yangi',
                'drivenKm' => 50_000,
            ],
            [
                'images' => [
                    'main' => [
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                        ['url' => 'https://via.placeholder.com/150', 'title' => ''],
                    ],
                ],
                'price' => [CurrencyRate::USD => 34_000, CurrencyRate::UZS => 34_000_000],
                'currency' => CurrencyRate::USD,
                'videos' => [
                    ['url' => 'https://via.placeholder.com/150', 'title' => 'Obzor'],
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
                'user' => 3,
                'userCarId' => 1,
                'category' => 7,
                'service' => 1,
                'details' => ["1998-yil qurilgan", "Lift mavjud"],
                'priceOptions' => ['Narxi kelishiladi', 'Kredit', 'Nasiya savdo', 'Ayirboshlash mumkin'],
                'fuelType' => ['Benzin', 'Gaz'],
                'engineSize' => 1.6,
                'engineType' => 'Gibrid',
                'transmission' => 'Mehanik',
                'bodyType' => 'Sedan',
                'manufacturingYear' => 1998,
                'color' => 'Qora',
                'state' => 'Yangi',
                'drivenKm' => 50_000,
            ],
        ];
    }

    private function generateSlug(string $key = 'I'): string
    {
        return 'A' . $key . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);
    }

    public function getDependencies(): array
    {
        return [
            UserCarFixtures::class,
            RealEstateAnnouncementFixtures::class,
        ];
    }
}
