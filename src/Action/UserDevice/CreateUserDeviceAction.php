<?php

declare(strict_types=1);

namespace App\Action\UserDevice;

use App\Dto\UserDevice\UserDeviceDto;
use App\Dto\UserDevice\UserDeviceRequestDto;
use App\Entity\UserDevice;
use App\Enum\UserDefaultCount;
use App\Enum\UserLanguage;
use Doctrine\ORM\EntityManagerInterface;

final class CreateUserDeviceAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(UserDeviceRequestDto $dto): UserDeviceDto
    {
        $device = (new UserDevice())
            ->setDeviceToken($dto->deviceToken)
            ->setBonus(UserDefaultCount::VIEW->value)
            ->setLang(UserLanguage::from($dto->lang))
            ->setDeviceType($dto->deviceType);

        $this->em->persist($device);
        $this->em->flush();

        return UserDeviceDto::fromEntity($device);
    }
}
