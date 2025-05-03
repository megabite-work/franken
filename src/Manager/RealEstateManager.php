<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\RealEstate\RealEstateDto;
use App\Dto\Response\ListResponse;
use App\Entity\Location;
use App\Entity\RealEstate;
use App\Entity\Service;
use App\Entity\User;
use App\Exception\ErrorException;
use App\Service\Hamkor\HamkorService;
use Doctrine\ORM\EntityManagerInterface;

final class RealEstateManager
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
            ->findOneBy(['key' => RealEstate::FETCH_SERVICE_KEY]);
        $identifier = $user->getIdentification()?->getIdentifier();

        if (! $identifier || $user->getBalance() < $service->getPrice()) {
            throw new ErrorException('RealEstate', 'User not identified or not enough balance');
        }

        $hamkorResponse = $this->hamkorService->getRealEstateAndTransport($user->getIdentification()->getIdentifier());
        $user->setBalance($user->getBalance() - $service->getPrice());
        $this->userTransactionManager->createAndPersistForService($user, $service->getPrice(), $service->getId());
        $this->userServiceManager->createAndPersist($user, $service);
        if (!isset($user->getBonus()['announcement'])) {
            $bonus = $user->getBonus();
            $bonus['announcement'] = 1;
            $user->setBonus($bonus);
        }

        $result = array_map(
            fn($item) => $this->create($item, $user),
            $hamkorResponse->realEstates
        );
        $this->em->flush();

        return $result;
    }

    public function list(User $user): ListResponse
    {
        $data = $this->em->getRepository(RealEstate::class)->findBy(['user' => $user]);

        \array_walk_recursive($data, function (&$entity) {
            $entity = RealEstateDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id, User $user): RealEstateDto
    {
        return RealEstateDto::fromEntity(
            $this->em->getRepository(RealEstate::class)
                ->findOneBy(criteria: compact('id', 'user'))
        );
    }

    private function create(array $item, User $user): RealEstateDto
    {
        $location = $this->em->getRepository(Location::class)
            ->findDistrictByCodeWithParent(intval($item['ns11_code']));
        $address = [
            'region' => $location->getParent()->getTitle()['uz'],
            'district' => $location->getTitle()['uz'],
            'street' => $item['address'],
        ];
        $realEstate = (new RealEstate())
            ->setTitle($item['obj_name'])
            ->setCadastreCode($item['obj_code'])
            ->setAddress($address)
            ->setInvCost($item['inv_cost'])
            ->setTotalArea($item['total_area'])
            ->setLandArea($item['land_area'])
            ->setPercentage($item['percentage'])
            ->setExtraLandArea($item['land_extra_area'])
            ->setUser($user);
        $this->em->persist($realEstate);

        return RealEstateDto::fromEntity($realEstate);
    }
}
