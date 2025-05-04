<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Auth\PhoneVerifyDto;
use App\Dto\Auth\PincodeDto;
use App\Dto\Auth\RegisterDto;
use App\Dto\Auth\ResetPasswordDto;
use App\Dto\User\UserDto;
use App\Entity\Otp;
use App\Entity\User;
use App\Exception\ErrorException;
use App\Message\SmsNotification;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AuthorizationManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private MessageBusInterface $bus,
        private UserPasswordHasherInterface $passwordHasher,
        private UserDeviceManager $userDeviceManager,
    ) {}

    public function sendOtp(PhoneVerifyDto $dto): void
    {
        try {
            $otp = $this->em->getRepository(Otp::class)->findOneBy(["phone" => $dto->phone]);
            // $code = (string) random_int(1000, 9999);
            $code = "1234";

            if ($otp !== null) {
                if (! $otp->isExpired()) {
                    return;
                }

                $otp
                    ->setCode($code)
                    ->setExpiresAt(new \DateTimeImmutable('+2 minutes'));
            } else {
                $otp = (new Otp())
                    ->setPhone($dto->phone)
                    ->setCode($code)
                    ->setExpiresAt(new \DateTimeImmutable('+2 minutes'));
                $this->em->persist($otp);
            }

            $this->bus->dispatch(new SmsNotification($dto->phone, $code));
        } catch (\Throwable $th) {
            throw new ErrorException('Verify Code', 'Failed to verify code with: ' . $th->getMessage());
        }
    }

    public function checkOtp(PhoneVerifyDto $dto): bool
    {
        $otp = $this->em->getRepository(Otp::class)->findOneBy(['phone' => $dto->phone, 'code' => (string) $dto->code]);

        if ($otp === null || $otp->isExpired()) {
            return false;
        }

        $this->em->remove($otp);

        return true;
    }

    public function register(RegisterDto $dto): UserDto
    {
        $user = (new User())
            ->setPhone($dto->phone)
            ->setUsername($dto->username)
            ->setFirstName($dto->firstName)
            ->setLastName($dto->lastName);
        $user->setPassword($this->passwordHasher->hashPassword($user, $dto->password));
        $this->em->persist($user);
        $this->userDeviceManager->assignToUser($dto->deviceToken, $user);

        return UserDto::fromEntity($user);
    }

    public function setPincode(PincodeDto $dto): void
    {
        $user = $this->em->getRepository(User::class)->findOneBy(['phone' => $dto->phone]);
        $user->setPincode(password_hash($dto->pincode, PASSWORD_DEFAULT));
    }

    public function resetPasssword(ResetPasswordDto $dto): void
    {
        $user = $this->em->getRepository(User::class)->findOneBy(['phone' => $dto->phone]);
        $user->setPassword($this->passwordHasher->hashPassword($user, $dto->password));
    }

    public function me(int $id): UserDto
    {
        return UserDto::forMe(
            $this->em->getRepository(User::class)->findMe($id)
        );
    }
}
