<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\User;
use App\Entity\UserCar;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class UserCarFixtures extends Fixture
{
    public function __construct(private EntityManagerInterface $em) {}

    public function load(ObjectManager $manager): void
    {
        foreach ($this->getData() as $item) {
            $categoryId = $this->em->getRepository(Category::class)->getCategoryIdByCarType($item['autotype'])->getId();
            $entity = (new UserCar())
                ->setCategoryId($categoryId)
                ->setUser($this->em->getReference(User::class, $item['user']))
                ->setModel($item['model'])
                ->setColor($item['color'])
                ->setManufacturingYear($item['year'])
                ->setAutotype($item['autotype'])
                ->setBodyNumber($item['kuzov'])
                ->setEngineNumber($item['motor'])
                ->setShassiNumber($item['shassi'])
                ->setRegNumber($item['gosNumber'])
                ->setRegDate($item['regDate'])
                ->setDivision($item['division'])
                ->setOwner($item['owner'])
                ->setOwnerAddress($item['ownerAddress']);
            $manager->persist($entity);
        }

        $manager->flush();
    }

    public function getData(): array
    {
        return [
            [
                'user' => 1,
                'model' => 'DAMAS',
                'color' => 'OQ',
                'year' => 2023,
                'autotype' => 2,
                'kuzov' => null,
                'motor' => 'XWB7T12YDRP815592',
                'shassi' => 'XWB7T12YDRP815592',
                'gosNumber' => '60O139DB',
                'regDate' => '29.11.2023',
                'division' => "Andijon viloyati RO' va IOB",
                'owner' => 'RAXMONOV SOYIBJON XAYRULLOEVICH',
                'ownerAddress' => 'ANDIJON VILOYATI, PAXTAOBOD TUMANI, ПАХТАКОР КФЙ ТЎРАОБОД МФЙ, 45-UY',
            ],
            [
                'user' => 1,
                'model' => 'COBALT',
                'color' => 'JIGARRANG',
                'year' => 2023,
                'autotype' => 2,
                'kuzov' => null,
                'motor' => 'XWBJF69VEPA122818',
                'shassi' => '-',
                'gosNumber' => '60S300RA',
                'regDate' => '01.04.2024',
                'division' => "3-TRO'G (Paxtaobod t)",
                'owner' => 'RAXMONOV SOYIBJON XAYRULLOEVICH',
                'ownerAddress' => 'ANDIJON VILOYATI, PAXTAOBOD TUMANI',
            ],
        ];
    }
}
