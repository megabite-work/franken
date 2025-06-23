<?php

declare(strict_types=1);

namespace App\Action\Authorization;

use App\Dto\Auth\PincodeDto;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;

final class SetPincodeAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserRepository $repo,
    ) {
    }

    public function __invoke(PincodeDto $dto): void
    {
        $user = $this->repo->findOneBy(['phone' => $dto->phone]);
        $user->setPincode(password_hash($dto->pincode, PASSWORD_DEFAULT));
        $this->em->flush();
    }
}
