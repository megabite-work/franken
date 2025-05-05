<?php

declare(strict_types=1);

namespace App\Action\UserDevice;

use App\Dto\UserDevice\UserDeviceDto;
use App\Dto\UserDevice\UserDeviceRequestDto;
use App\Entity\UserDevice;
use Doctrine\ORM\EntityManagerInterface;

final class CreateUserDeviceAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(UserDeviceRequestDto $dto): UserDeviceDto
    {
        $device = (new UserDevice())
            ->setDeviceToken($dto->deviceToken)
            ->setBonus(UserDevice::DEFAULT_VIEW_COUNT)
            ->setLang($dto->lang)
            ->setDeviceType($dto->deviceType);

        $this->em->persist($device);
        $this->em->flush();

        return UserDeviceDto::fromEntity($device);
    }
}
