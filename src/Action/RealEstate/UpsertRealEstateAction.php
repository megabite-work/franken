<?php

declare(strict_types=1);

namespace App\Action\RealEstate;

use App\Dto\RealEstate\RealEstateDto;
use App\Entity\Category;
use App\Entity\RealEstate;
use App\Entity\User;
use App\Repository\LocationRepository;
use App\Repository\RealEstateRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpsertRealEstateAction
{
    public function __construct(
        private RealEstateRepository $repo,
        private EntityManagerInterface $em,
        private LocationRepository $locationRepository,
    ) {}

    public function __invoke(array $items, User $user): array
    {
        $realEstates = $this->repo->findBy(['user' => $user]);
        $result = [];

        foreach ($items as $item) {
            foreach ($realEstates as $estate) {
                if ($estate->getCadastreCode() === $item['obj_code']) {
                    $realEstate = $estate;
                    $realEstate->setUpdatedAt(new \DateTime());
                } else {
                    $location = $this->locationRepository
                        ->findDistrictByCodeWithParent(intval($item['ns11_code']));
                    $address = [
                        'region' => $location->getParent()->getTitle()['uz'],
                        'district' => $location->getTitle()['uz'],
                        'street' => $item['address'],
                    ];
                    $categoryId = $this->em->getRepository(Category::class)->getCategoryIdByRealEstateName()->getCategoryId();
                    $realEstate = (new RealEstate())
                        ->setCategoryId($categoryId)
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
