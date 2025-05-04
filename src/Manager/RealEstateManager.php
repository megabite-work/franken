<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\RealEstate\RealEstateDto;
use App\Dto\Response\ListResponse;
use App\Entity\Location;
use App\Entity\RealEstate;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

final class RealEstateManager
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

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

    public function upsert(array $items, User $user): array
    {
        $realEstates = $this->em->getRepository(RealEstate::class)->findBy(['user' => $user]);
        $result = [];
        foreach ($items as $item) {
            foreach ($realEstates as $estate) {
                if ($estate->getCadastreCode() === $item['obj_code']) {
                    $realEstate = $estate;
                    $realEstate->setUpdatedAt(new \DateTime());
                } else {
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
                }
                $result[] = RealEstateDto::fromEntity($realEstate);
            }
        }

        return $result;
    }
}
