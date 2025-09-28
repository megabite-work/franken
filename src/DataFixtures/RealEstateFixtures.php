<?php

namespace App\DataFixtures;

use App\Entity\Announcement;
use App\Entity\Category;
use App\Entity\ModerationHistory;
use App\Entity\RealEstate;
use App\Entity\Tariff;
use App\Entity\User;
use App\Entity\UserTariff;
use App\Entity\UserTransaction;
use App\Enum\AnnouncementType;
use App\Enum\UserRole;
use App\Factory\ModerationHistoryFactory;
use App\Factory\PartnerFactory;
use App\Factory\RealEstateAnnouncementFactory;
use App\Factory\ServiceFactory;
use App\Factory\ServiceRequestFactory;
use App\Factory\ServiceRequestItemFactory;
use App\Factory\StaffFactory;
use App\Factory\UserTransactionFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class RealEstateFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function load(ObjectManager $manager): void
    {
        $tariff = $this->em->getRepository(Tariff::class)->findOneBy(['type' => Tariff::TYPE_POST, 'limit' => 1]);

        UserTransactionFactory::createMany(1, fn($i) => [
            'type' => UserTransaction::OUTPUT,
            'status' => UserTransaction::STATUS_SUCCESS,
            'tariff' => $this->em->getRepository(Tariff::class)->findOneBy(['type' => Tariff::TYPE_BASE, 'limit' => 600]),

        ]);

        $manager->persist(
            (new UserTariff())
                ->setUser($this->em->getReference(User::class, 1))
                ->setTariff($this->em->getRepository(Tariff::class)->findOneBy(['type' => Tariff::TYPE_BASE, 'limit' => 600]))
                ->setUsed(0)
                ->setLimit(600)
                ->setStartedAt(new \DateTimeImmutable())
                ->setExpiresAt(new \DateTimeImmutable("+1 month"))
        );
        foreach ($this->getData() as $item) {
            $category = $this->em->getRepository(Category::class)->getCategoryByRealEstateName($item['title']);
            $entity = (new RealEstate())
                ->setCategoryId($category->getId())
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

            // created 5 announcements
            RealEstateAnnouncementFactory::createMany(5, fn($i) => [
                'realEstate' => $entity,
                'user' => $this->em->getReference(User::class, $item['user']),
                'category' => $category,
                'views' => 0,
                'status' => Announcement::STATUS_CREATED,
                'message' => null,
                'sendModerationAt' => null,
                'expiredAt' => null,
                'topExpiredAt' => null,
                'stoppedAt' => null,
                'payedAt' => null,
                'acceptedAt' => null,
            ]);

            // sent_to_moderation 5 announcements
            RealEstateAnnouncementFactory::createMany(5, fn($i) => [
                'realEstate' => $entity,
                'user' => $this->em->getReference(User::class, $item['user']),
                'category' => $category,
                'views' => 0,
                'status' => Announcement::STATUS_SENT_TO_MODERATION,
                'message' => null,
                'sendModerationAt' => new \DateTime(),
                'expiredAt' => null,
                'topExpiredAt' => null,
                'stoppedAt' => null,
                'payedAt' => new \DateTime(),
                'acceptedAt' => null,
            ]);

            UserTransactionFactory::createMany(5, fn($i) => [
                'type' => UserTransaction::RESERVED,
                'status' => UserTransaction::STATUS_PENDING,
                'announcement' => RealEstateAnnouncementFactory::random(['status' => Announcement::STATUS_SENT_TO_MODERATION]),
                'tariff' => $tariff,

            ]);

            ModerationHistoryFactory::createMany(5, fn($i) => [
                'announcement' => RealEstateAnnouncementFactory::random(['status' => Announcement::STATUS_SENT_TO_MODERATION]),
                'moderator' => StaffFactory::random(['role' => UserRole::MODERATOR]),

            ]);

            // active 5 announcements
            RealEstateAnnouncementFactory::createMany(5, fn($i) => [
                'realEstate' => $entity,
                'user' => $this->em->getReference(User::class, $item['user']),
                'category' => $category,
                'views' => 10,
                'status' => Announcement::STATUS_ACTIVE,
                'message' => null,
                'sendModerationAt' => new \DateTime(),
                'expiredAt' => (new \DateTime())->modify('+10 day'),
                'topExpiredAt' => null,
                'stoppedAt' => null,
                'payedAt' => new \DateTime(),
                'acceptedAt' => new \DateTime(),
            ]);

            UserTransactionFactory::createMany(5, fn($i) => [
                'type' => UserTransaction::OUTPUT,
                'status' => UserTransaction::STATUS_SUCCESS,
                'announcement' => RealEstateAnnouncementFactory::random(['status' => Announcement::STATUS_ACTIVE]),
                'tariff' => $tariff,

            ]);

            ModerationHistoryFactory::createMany(5, fn($i) => [
                'announcement' => RealEstateAnnouncementFactory::random(['status' => Announcement::STATUS_ACTIVE]),
                'moderator' => StaffFactory::random(['role' => UserRole::MODERATOR]),
                'finishedAt' => (new \DateTime())->modify("+{$i} day"),
                'status' => ModerationHistory::STATUS_ACCEPTED

            ]);

            // not active 5 announcements
            RealEstateAnnouncementFactory::createMany(5, fn($i) => [
                'realEstate' => $entity,
                'user' => $this->em->getReference(User::class, $item['user']),
                'category' => $category,
                'views' => 100,
                'status' => Announcement::STATUS_NOT_ACTIVE,
                'message' => null,
                'sendModerationAt' => new \DateTimeImmutable("-6 days"),
                'acceptedAt' => new \DateTimeImmutable("-5 days"),
                'expiredAt' => (new \DateTimeImmutable("+5 days")),
                'topExpiredAt' => null,
                'stoppedAt' => (new \DateTime())->modify('-1 day'),
                'payedAt' => new \DateTimeImmutable("-6 days"),
            ]);

            UserTransactionFactory::createMany(5, fn($i) => [
                'type' => UserTransaction::OUTPUT,
                'status' => UserTransaction::STATUS_SUCCESS,
                'announcement' => RealEstateAnnouncementFactory::random(['status' => Announcement::STATUS_NOT_ACTIVE]),
                'tariff' => $tariff,

            ]);

            ServiceRequestFactory::createMany(
                number: 10,
                attributes: function ($i) use ($item) {
                    $rea = RealEstateAnnouncementFactory::random(['status' => Announcement::STATUS_ACTIVE])->_real();
                    return [
                        'slug' => $rea->getCategory()->getType()->getSlugKey(),
                        'object' => $rea->getObject(),
                        'user' => $this->em->getReference(User::class, $item['user']),
                        'moderator' => StaffFactory::random(['role' => UserRole::MODERATOR]),
                    ];
                }
            );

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

    public function getDependencies(): array
    {
        return [
            AppFixtures::class,
            TariffFixtures::class,
        ];
    }
}
