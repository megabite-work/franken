<?php

declare(strict_types=1);

namespace App\Action\Authorization;

use App\Dto\Auth\PhoneVerifyDto;
use App\Repository\OtpRepository;
use App\Service\PhoneNumberSanitizer;
use Doctrine\ORM\EntityManagerInterface;

final class CheckOtpAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private OtpRepository $repo,
    ) {
    }

    public function __invoke(PhoneVerifyDto $dto): bool
    {
        $otp = $this->repo->findOneBy(['phone' => PhoneNumberSanitizer::sanitize($dto->phone), 'code' => (string) $dto->code]);

        if (null === $otp || $otp->isExpired()) {
            return false;
        }

        $this->em->remove($otp);
        $this->em->flush();

        return true;
    }
}
