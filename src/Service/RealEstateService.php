<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\RealEstate\RealEstateDto;
use App\Dto\Response\ListResponse;
use App\Entity\RealEstate;
use App\Entity\Service;
use App\Entity\User;
use App\Exception\ErrorException;
use App\Repository\RealEstateRepository;
use App\Service\Hamkor\HamkorService;
use Doctrine\ORM\EntityManagerInterface;

final class RealEstateService
{
    public function __construct(
        private EntityManagerInterface $em,
        private RealEstateRepository $realEstateRepository,
        private HamkorService $hamkorService,
    ) {}

    public function fetch(User $user): array
    {
        $price = $this->em
            ->getRepository(Service::class)
            ->findOneBy(['key' => RealEstate::FETCH_SERVICE_KEY])
            ->getPrice();
        $identifier = $user->getIdentification()?->getIdentifier();

        if (! $identifier || $user->getBalance() < $price) {
            throw new ErrorException('RealEstate', 'Not enough balance');
        }

        $hamkorResponse = $this->hamkorService->getRealEstateAndTransport(
            $user->getIdentification()->getIdentifier()
        );
        $user->setBalance($user->getBalance() - $price);

        $result = array_map(
            fn($item) => $this->create($item, $user),
            $hamkorResponse->realEstates
        );
        $this->em->flush();

        return $result;
    }

    public function list(User $user): ListResponse
    {
        $data = $this->realEstateRepository->findBy(['user' => $user]);

        \array_walk_recursive($data, function (&$entity) {
            $entity = RealEstateDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id, User $user): RealEstateDto
    {
        return RealEstateDto::fromEntity(
            $this->realEstateRepository
                ->findOneBy(criteria: compact('id', 'user'))
        );
    }

    private function create(array $item, User $user): RealEstateDto
    {
        $address = [
            'region' => $item['ns10_code'],
            'district' => $item['ns11_code'],
            'address' => $item['address'],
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
