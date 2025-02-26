<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\PhoneVerifyDto;
use App\Entity\PhoneVerifyToken;
use App\Exception\ErrorException;
use App\Message\SmsNotification;
use App\Repository\PhoneVerifyTokenRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final class AuthService
{
    public function __construct(
        private EntityManagerInterface $em,
        private PhoneVerifyTokenRepository $phoneVerifyTokenRepository,
        private MessageBusInterface $bus
    ) {}

    public function phoneVerify(PhoneVerifyDto $dto): void
    {
        try {
            $phoneVerifyToken = $this->phoneVerifyTokenRepository->findOneBy(["phone" => $dto->phone]);
            $code = random_int(1000, 9999);

            if ($phoneVerifyToken !== null) {
                if (! $phoneVerifyToken->isTokenExpired()) {
                    return;
                }

                $phoneVerifyToken
                    ->setCode($code)
                    ->setExpiresAt(new \DateTime());
            } else {
                $phoneVerifyToken = (new PhoneVerifyToken())
                    ->setPhone($dto->phone)
                    ->setCode($code)
                    ->setExpiresAt(new \DateTime());
                $this->em->persist($phoneVerifyToken);
            }

            $this->em->flush();
            $this->bus->dispatch(new SmsNotification($dto->phone, $code));
        } catch (\Throwable $th) {
            throw new ErrorException('Phone Verify', 'Failed to verify phone with: ' . $th->getMessage());
        }
    }
}
