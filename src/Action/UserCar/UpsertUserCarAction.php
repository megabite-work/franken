<?php

declare(strict_types=1);

namespace App\Action\UserCar;

use App\Dto\UserCar\UserCarDto;
use App\Entity\User;
use App\Entity\UserCar;
use App\Repository\LocationRepository;
use App\Repository\UserCarRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpsertUserCarAction
{
    public function __construct(
        private UserCarRepository $repo,
        private EntityManagerInterface $em,
        private LocationRepository $locationRepository,
    ) {
    }

    public function __invoke(array $items, User $user): array
    {
        $userCars = $this->repo->findBy(['user' => $user]);
        $result = [];

        foreach ($items as $item) {
            foreach ($userCars as $car) {
                if ($car->getRegNumber() === $item['GOS_NUMBER']) {
                    $userCar = $car;
                    $userCar->setUpdatedAt(new \DateTime());
                } else {
                    $userCar = (new UserCar())
                        ->setModel($item['MODEL'])
                        ->setColor($item['COLOR'])
                        ->setManufacturingYear($item['YEAR'])
                        ->setAutoType($item['AUTOTYPE'])
                        ->setBodyNumber($item['KUZOV'])
                        ->setEngineNumber($item['MOTOR'])
                        ->setShassiNumber($item['SHASSI'])
                        ->setRegNumber($item['GOS_NUMBER'])
                        ->setRegDate($item['REG_DATE'])
                        ->setDivision($item['DIVISION'])
                        ->setOwner($item['OWNER'])
                        ->setOwnerAddress($item['ADDRES'])
                        ->setUser($user);
                    $this->em->persist($userCar);
                }

                $result[] = UserCarDto::fromEntity($userCar);
            }
        }

        return $result;
    }
}
