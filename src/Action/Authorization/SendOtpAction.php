<?php

declare(strict_types=1);

namespace App\Action\Authorization;

use App\Dto\Auth\PhoneVerifyDto;
use App\Entity\Otp;
use App\Exception\ErrorException;
use App\Message\SmsNotification;
use App\Repository\OtpRepository;
use App\Service\PhoneNumberSanitizer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final class SendOtpAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private MessageBusInterface $bus,
        private OtpRepository $repo,
    ) {
    }

    public function __invoke(PhoneVerifyDto $dto): void
    {
        $dto->phone = PhoneNumberSanitizer::sanitize($dto->phone);
        try {
            $otp = $this->repo->findOneBy(['phone' => $dto->phone]);
            // $code = (string) random_int(1000, 9999);
            $code = '1234';

            if (null !== $otp) {
                if (!$otp->isExpired()) {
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

            $this->em->flush();
            $this->bus->dispatch(new SmsNotification($dto->phone, $code));
        } catch (\Throwable $th) {
            throw new ErrorException('Verify Code', 'Failed to verify code with: '.$th->getMessage());
        }
    }
}
