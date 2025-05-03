<?php

declare(strict_types=1);

namespace App\Manager;

use App\Entity\Service;
use App\Entity\User;
use App\Entity\UserService;
use Doctrine\ORM\EntityManagerInterface;

final class UserServiceManager
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function createAndPersist(User $user, Service $service): void
    {
        $userService = new UserService($user, $service);
        $this->em->persist($userService);
    }
}
