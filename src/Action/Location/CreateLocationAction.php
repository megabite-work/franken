<?php

declare(strict_types=1);

namespace App\Action\Location;

use App\Entity\Location;
use Doctrine\ORM\EntityManagerInterface;

final class CreateLocationAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(array $name, string $code, ?Location $parent = null): Location
    {
        $location = (new Location())
            ->setTitle($name)
            ->setCode($code);

        if ($parent) {
            $location->setParent($parent)->setIsActive(true);
        } elseif (10 == $code) {
            $location->setIsActive(true);
        }

        $this->em->persist($location);
        $this->em->flush();

        return $location;
    }
}
