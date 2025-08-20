<?php

declare(strict_types=1);

namespace App\Action\Authorization;

use App\Dto\Auth\ResetPasswordDto;
use App\Repository\UserRepository;
use App\Service\PhoneNumberSanitizer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class ResetPasswordAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserRepository $repo,
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function __invoke(ResetPasswordDto $dto): void
    {
        $user = $this->repo->findOneBy(['phone' => PhoneNumberSanitizer::sanitize($dto->phone)]);
        $user->setPassword($this->passwordHasher->hashPassword($user, $dto->password));
        $this->em->flush();
    }
}
