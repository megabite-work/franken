<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\UserDevice\UserDeviceDto;
use App\Dto\UserDevice\UserDeviceQueryDto;
use App\Dto\UserDevice\UserDeviceRequestDto;
use App\Entity\User;
use App\Entity\UserDevice;
use Doctrine\ORM\EntityManagerInterface;

final class UserDeviceManager
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function create(UserDeviceRequestDto $dto): void
    {
        $device = (new UserDevice())
            ->setDeviceToken($dto->deviceToken)
            ->setBonus(UserDevice::DEFAULT_VIEW_COUNT)
            ->setLang($dto->lang)
            ->setDeviceType($dto->deviceType);

        $this->em->persist($device);
        $this->em->flush();
    }

    public function update(string $deviceToken): void
    {
        $device = $this->em->getRepository(UserDevice::class)->findOneBy(['deviceToken' => $deviceToken]);
        $device->setLastActiveAt(new \DateTimeImmutable());
        $this->em->flush();
    }

    public function delete(int $id): void
    {
        $device = $this->em->getRepository(UserDevice::class)->find($id);
        $this->em->remove($device);
        $this->em->flush();
    }

    public function list(UserDeviceQueryDto $dto): array
    {
        return array_map(
            fn(UserDevice $userDevice) => UserDeviceDto::fromEntity($userDevice),
            $this->em->getRepository(UserDevice::class)->findByQueryDto($dto)
        );
    }

    public function exists(string $deviceToken): bool
    {
        return $this->em
            ->getRepository(UserDevice::class)
            ->findOneBy(['deviceToken' => $deviceToken]) !== null;
    }

    public function assignToUser(string $deviceToken, User $user): void
    {
        $userDevice = $this->em
            ->getRepository(UserDevice::class)
            ->findOneBy(['deviceToken' => $deviceToken]);
        $userDevice->setUser($user);
        $user->setBonus(['view' => $userDevice->getBonus()])->setLang($userDevice->getLang());
        $userDevice->setBonus(0);
    }
}
