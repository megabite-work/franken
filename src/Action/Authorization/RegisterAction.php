<?php

declare(strict_types=1);

namespace App\Action\Authorization;

use App\Dto\Auth\RegisterDto;
use App\Dto\User\UserDto;
use App\Entity\User;
use App\Entity\UserDevice;
use App\Enum\UserRole;
use App\Repository\UserDeviceRepository;
use App\Service\PhoneNumberSanitizer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class RegisterAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher,
        private UserDeviceRepository $userDeviceRepository,
    ) {
    }

    public function __invoke(RegisterDto $dto): UserDto
    {
        $user = (new User())
            ->setPhone(PhoneNumberSanitizer::sanitize($dto->phone))
            ->setFirstName($dto->firstName)
            ->setLastName($dto->lastName)
            ->setRole(UserRole::USER);
        $user->setPassword($this->passwordHasher->hashPassword($user, $dto->password));
        $this->em->persist($user);
        $this->assign($dto->deviceToken, $user);
        $this->em->flush();

        return UserDto::fromEntity($user);
    }

    private function assign(string $deviceToken, User $user)
    {
        /** @var UserDevice $userDevice */
        $userDevice = $this->userDeviceRepository->findOneBy(['deviceToken' => $deviceToken]);
        $userDevice->setUser($user);
        $user->setBonus(['view' => $userDevice->getBonus()])->setLang($userDevice->getLang());
        $userDevice->setBonus(0);
    }
}
