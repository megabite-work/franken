<?php

declare(strict_types=1);

namespace App\Action\Staff;

use App\Dto\Staff\StaffDto;
use App\Dto\Staff\StaffRequestDto;
use App\Entity\Staff;
use App\Enum\UserLanguage;
use App\Enum\UserRole;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class CreateModeratorAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function __invoke(StaffRequestDto $dto): StaffDto
    {
        $moderator = (new Staff())
            ->setLogin($dto->login)
            ->setFullName($dto->fullName)
            ->setScopes($dto->scopes)
            ->setTypes($dto->types)
            ->setLang(UserLanguage::UZBEK_LATIN)
            ->setRole(UserRole::MODERATOR);
        $moderator->setPassword($this->passwordHasher->hashPassword($moderator, $dto->password));
        $this->em->persist($moderator);
        $this->em->flush();

        return StaffDto::fromEntity($moderator);
    }
}
