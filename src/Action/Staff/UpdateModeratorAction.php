<?php

declare(strict_types=1);

namespace App\Action\Staff;

use App\Dto\Staff\StaffRequestDto;
use App\Repository\StaffRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class UpdateModeratorAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher,
        private StaffRepository $repo,
    ) {
    }

    public function __invoke(int $id, StaffRequestDto $dto): void
    {
        $staff = $this->repo->findById($id);
        $staff->setFullName($dto->fullName)
            ->setLogin($dto->login)
            ->setActive($dto->isActive)
            ->setScopes($dto->scopes())
            ->setTypes($dto->types());

        if ($dto->password) {
            $staff->setPassword(
                $this->passwordHasher->hashPassword($staff, $dto->password)
            );
        }

        $this->em->flush();
    }
}
