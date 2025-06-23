<?php

declare(strict_types=1);

namespace App\Action\UserDevice;

use App\Entity\UserDevice;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteUserDeviceAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id): void
    {
        $device = $this->em->find(UserDevice::class, $id);
        $this->em->remove($device);
        $this->em->flush();
    }
}
