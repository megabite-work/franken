<?php

declare(strict_types=1);

namespace App\Action\Location;

use App\Dto\Location\LocationRequestDto;
use App\Entity\Location;
use App\Repository\LocationRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateLocationAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private LocationRepository $repo,
    ) {
    }

    public function __invoke(int $id, LocationRequestDto $dto): void
    {
        /** @var Location $location */
        $location = $this->repo->findOneBy(['id' => $id]);
        $location->setIsActive($dto->isActive);
        $this->em->flush();
    }
}
