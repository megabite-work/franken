<?php

declare(strict_types=1);

namespace App\Action\UserDevice;

use App\Entity\UserDevice;
use App\Repository\UserDeviceRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateUserDeviceLastActiveDateAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserDeviceRepository $repo,
    ) {
    }

    public function __invoke(string $deviceToken): void
    {
        /**
         * @var UserDevice $device
         */
        $device = $this->repo->findOneBy(['deviceToken' => $deviceToken]);
        $device->setLastActiveAt(new \DateTimeImmutable());
        $this->em->flush();
    }
}
