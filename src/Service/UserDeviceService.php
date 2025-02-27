<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\UserDevice\CreateUserDeviceDto;
use App\Dto\UserDevice\UserDeviceDto;
use App\Dto\UserDevice\UserDeviceQueryDto;
use App\Entity\User;
use App\Entity\UserDevice;
use App\Exception\ErrorException;
use App\Repository\UserDeviceRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UserDeviceService
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserDeviceRepository $userDeviceRepository
    ) {}

    public function create(CreateUserDeviceDto $dto, User $user): void
    {
        $device = (new UserDevice())
            ->setUser($user)
            ->setDeviceToken($dto->deviceToken)
            ->setDeviceType($dto->deviceType);

        $this->em->persist($device);
        $this->em->flush();
    }

    public function list(UserDeviceQueryDto $dto): array
    {
        return array_map(
            fn(UserDevice $userDevice) => UserDeviceDto::fromEntity($userDevice),
            $this->userDeviceRepository->findByQueryDto($dto)
        );
    }

    public function delete(int $id): void
    {
        $device = $this->userDeviceRepository->find($id);

        if ($device === null) {
            throw new ErrorException('User device', sprintf('User Device with id "%s" not found', $id));
        }

        $this->em->remove($device);
        $this->em->flush();
    }
}
