<?php

declare(strict_types=1);

namespace App\Action\User;

use App\Dto\Auth\RegisterDto;
use App\Dto\User\UserDto;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class CreateAdministrativePersonalAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher,
    ) {}

    public function __invoke(RegisterDto $dto): UserDto
    {
        $user = (new User())
            ->setPhone($dto->phone)
            ->setUsername($dto->username)
            ->setLang($dto->lang)
            ->setRole($dto->role);
        $user->setPassword($this->passwordHasher->hashPassword($user, $dto->password));
        $this->em->persist($user);
        $this->em->flush();

        return UserDto::fromOperator($user);
    }
}
