<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Response\ListResponse;
use App\Dto\UserCar\UserCarDto;
use App\Entity\Service;
use App\Entity\User;
use App\Entity\UserCar;
use App\Exception\ErrorException;
use App\Manager\UserServiceManager;
use App\Manager\UserTransactionManager;
use App\Service\Hamkor\HamkorService;
use Doctrine\ORM\EntityManagerInterface;

final class UserCarManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private HamkorService $hamkorService,
        private UserTransactionManager $userTransactionManager,
        private UserServiceManager $userServiceManager
    ) {}

    public function fetch(User $user): array
    {
        $service = $this->em
            ->getRepository(Service::class)
            ->findOneBy(['key' => UserCar::FETCH_SERVICE_KEY]);
        $identifier = $user->getIdentification()?->getIdentifier();

        if (! $identifier || $user->getBalance() < $service->getPrice()) {
            throw new ErrorException('User Car', 'User not identified or not enough balance');
        }

        $hamkorResponse = $this->hamkorService->getRealEstateAndTransport(
            $user->getIdentification()->getIdentifier()
        );

        $user->setBalance($user->getBalance() - $service->getPrice());
        $this->userTransactionManager->createAndPersistForService($user, $service->getPrice(), $service->getId());
        $this->userServiceManager->createAndPersist($user, $service);
        // if ($user->getBonus() === null) {
        //     $user->setBonus([
        //         'view' => User::DEFAULT_VIEW_COUNT,
        //         'post' => User::DEFAULT_POST_COUNT,
        //     ]);
        // }

        $result = array_map(
            fn($item) => $this->create($item, $user),
            $hamkorResponse->userCars
        );
        $this->em->flush();

        return $result;
    }

    public function list(User $user): ListResponse
    {
        $data = $this->em->getRepository(UserCar::class)->findBy(['user' => $user]);

        \array_walk_recursive($data, function (&$entity) {
            $entity = UserCarDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id, User $user): UserCarDto
    {
        return UserCarDto::fromEntity(
            $this->em->getRepository(UserCar::class)
                ->findOneBy(criteria: compact('id', 'user'))
        );
    }

    public function upsert(array $items, User $user): array
    {
        $userCars = $this->em->getRepository(UserCar::class)->findBy(['user' => $user]);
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
