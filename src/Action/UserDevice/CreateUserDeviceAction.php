<?php

declare(strict_types=1);

namespace App\Action\UserDevice;

use App\Dto\UserDevice\UserDeviceDto;
use App\Dto\UserDevice\UserDeviceRequestDto;
use App\Entity\Bonus;
use App\Entity\UserDevice;
use App\Enum\UserDefaultCount;
use App\Enum\UserLanguage;
use Doctrine\ORM\EntityManagerInterface;

final class CreateUserDeviceAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(UserDeviceRequestDto $dto): UserDeviceDto
    {
        $bonus = $this->em->getRepository(Bonus::class)->findOneBy(['key' => UserDefaultCount::VIEW]);
        $device = (new UserDevice())
            ->setDeviceToken($dto->deviceToken)
            ->setBonus(intval($bonus->getValue()))
            ->setLang(UserLanguage::from($dto->lang))
            ->setDeviceType($dto->deviceType);

        $this->em->persist($device);
        $this->em->flush();

        return UserDeviceDto::fromEntity($device);
    }
}
