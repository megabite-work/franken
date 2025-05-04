<?php

declare(strict_types=1);

namespace App\Action\ServiceEntity;

use App\Entity\Service;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteServiceEntityAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id): void
    {
        $service = $this->em->find(Service::class, $id);
        $this->em->remove($service);
        $this->em->flush();
    }
}
