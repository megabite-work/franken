<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Location\LocationDto;
use App\Dto\Location\LocationQueryDto;
use App\Dto\Location\LocationRequestDto;
use App\Dto\Response\ListResponse;
use App\Entity\Location;
use Doctrine\ORM\EntityManagerInterface;

final class LocationManager
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function create(array $name, string $code, ?Location $parent = null): Location
    {
        $location = (new Location())
            ->setTitle($name)
            ->setCode($code);

        if ($parent) {
            $location->setParent($parent)->setIsActive(true);
        } elseif ($code == 10) {
            $location->setIsActive(true);
        }

        $this->em->persist($location);
        $this->em->flush();

        return $location;
    }

    public function findLocationByCode(string $code): ?Location
    {
        return $this->em->getRepository(Location::class)->findOneBy(['code' => $code]);
    }

    public function list(LocationQueryDto $dto): ListResponse
    {
        $data = $this->em->getRepository(Location::class)->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = LocationDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function update(int $id, LocationRequestDto $dto): void
    {
        $location = $this->em->getRepository(Location::class)->findOneBy(['id' => $id]);
        $location->setIsActive($dto->isActive);
        $this->em->flush();
    }
}
