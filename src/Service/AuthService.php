<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Auth\PhoneVerifyDto;
use App\Dto\Auth\PincodeDto;
use App\Dto\Auth\RegisterDto;
use App\Dto\Auth\ResetPasswordDto;
use App\Entity\PhoneVerifyToken;
use App\Entity\User;
use App\Exception\ErrorException;
use App\Message\SmsNotification;
use App\Repository\PhoneVerifyTokenRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AuthService
{
    public function __construct(
        private EntityManagerInterface $em,
        private PhoneVerifyTokenRepository $phoneVerifyTokenRepository,
        private MessageBusInterface $bus,
        private UserPasswordHasherInterface $passwordHasher,
        private UserRepository $userRepository
    ) {}

    public function sendVerifyCode(PhoneVerifyDto $dto): void
    {
        try {
            $verifyToken = $this->phoneVerifyTokenRepository->findOneBy(["phone" => $dto->phone]);
            $code = random_int(1000, 9999);

            if ($verifyToken !== null) {
                if (! $verifyToken->isTokenExpired()) {
                    return;
                }

                $verifyToken
                    ->setCode($code)
                    ->setExpiresAt(new \DateTimeImmutable('+2 minutes'));
            } else {
                $verifyToken = (new PhoneVerifyToken())
                    ->setPhone($dto->phone)
                    ->setCode($code)
                    ->setExpiresAt(new \DateTimeImmutable('+2 minutes'));
                $this->em->persist($verifyToken);
            }

            $this->em->flush();
            $this->bus->dispatch(new SmsNotification($dto->phone, $code));
        } catch (\Throwable $th) {
            throw new ErrorException('Verify Code', 'Failed to verify code with: ' . $th->getMessage());
        }
    }

    public function checkVerifyCode(PhoneVerifyDto $dto): bool
    {
        $verifyToken = $this->phoneVerifyTokenRepository->findOneBy(['phone' => $dto->phone, 'code' => $dto->code]);

        if ($verifyToken === null || $verifyToken->isTokenExpired()) {
            return false;
        }

        $this->em->remove($verifyToken);
        $this->em->flush();

        return true;
    }

    public function register(RegisterDto $dto): void
    {
        $user = (new User())->setPhone($dto->phone)->setUsername($dto->username);
        $user->setPassword($this->passwordHasher->hashPassword($user, $dto->password));
        $this->em->persist($user);
        $this->em->flush();
    }

    public function setPincode(PincodeDto $dto): void
    {
        $user = $this->userRepository->findOneBy(['phone' => $dto->phone]);
        $user->setPincode(password_hash($dto->pincode, PASSWORD_DEFAULT));
        $this->em->flush();
    }

    public function resetPasssword(ResetPasswordDto $dto): void
    {
        $user = $this->userRepository->findOneBy(['phone' => $dto->phone]);
        $user->setPassword($this->passwordHasher->hashPassword($user, $dto->password));
        $this->em->flush();
    }
}
