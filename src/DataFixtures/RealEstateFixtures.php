<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\RealEstate;
use App\Entity\User;
use App\Enum\AnnouncementType;
use App\Enum\UserRole;
use App\Factory\PartnerFactory;
use App\Factory\RealEstateAnnouncementFactory;
use App\Factory\ServiceFactory;
use App\Factory\ServiceRequestFactory;
use App\Factory\ServiceRequestItemFactory;
use App\Factory\StaffFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class RealEstateFixtures extends Fixture
{
    public function __construct(private EntityManagerInterface $em) {}

    public function load(ObjectManager $manager): void
    {
        foreach ($this->getData() as $item) {
            $categoryId = $this->em->getRepository(Category::class)->getCategoryIdByRealEstateName($item['title'])->getId();
            $entity = (new RealEstate())
                ->setCategoryId($categoryId)
                ->setCadastreCode($item['cadastreCode'])
                ->setTitle($item['title'])
                ->setInvCost($item['invCost'])
                ->setAddress($item['address'])
                ->setTotalArea($item['totalArea'])
                ->setLandArea($item['landArea'])
                ->setExtraLandArea($item['extraLandArea'])
                ->setPercentage($item['percentage'])
                ->setUser($this->em->getReference(User::class, $item['user']));
            $manager->persist($entity);

            RealEstateAnnouncementFactory::createMany(10, fn($i) => [
                'realEstate' => $entity,
                'user' => $this->em->getReference(User::class, $item['user']),
                'category' => $this->em->getReference(Category::class, $categoryId),
            ]);

            ServiceRequestFactory::createMany(10, fn($i) => [
                'slug' => RealEstateAnnouncementFactory::random()->_real()->getSlug(),
                'object' => RealEstateAnnouncementFactory::random()->_real()->getSlug(),
                'user' => $this->em->getReference(User::class, $item['user']),
                'moderator' => StaffFactory::random(['role' => UserRole::MODERATOR]),
            ]);

            ServiceRequestItemFactory::createMany(10, fn($i) => [
                'service' => ServiceFactory::random(['announcementType' => AnnouncementType::ESTATE]),
                'serviceRequest' => ServiceRequestFactory::random(),
                'price' => ServiceFactory::random()->_real()->getPrice(),
                'partner' => PartnerFactory::random(),
            ]);
        }

        $manager->flush();
    }

    public function getData(): array
    {
        return [
            [
                'cadastreCode' => '17:15:02:04:03:0043:0001:045',
                'title' => 'Квартира',
                'invCost' => 54_766_660,
                'address' => [
                    'region' => 'Toshkent shahar',
                    'district' => 'Yunusobod tumani',
                    'street' => 'Yunusobod ko\'chasi',
                    'home' => '45-uy',
                    'flat' => '1-xonadon',
                ],
                'totalArea' => 56.93,
                'landArea' => null,
                'extraLandArea' => 0,
                'percentage' => 0,
                'user' => 1,
            ],
            [
                'cadastreCode' => '17:10:04:03:01:0324',
                'title' => 'Индивидуальный дом',
                'invCost' => 103_407_496,
                'address' => [
                    'region' => 'Toshkent shahri',
                    'district' => 'Yunusobod tumani',
                    'street' => 'ТУРАОБОД ko\'chasi',
                    'home' => '45-uy',
                ],
                'totalArea' => 182.08,
                'landArea' => 2040,
                'extraLandArea' => 0,
                'percentage' => 0,
                'user' => 1,
            ],
        ];
    }
}
