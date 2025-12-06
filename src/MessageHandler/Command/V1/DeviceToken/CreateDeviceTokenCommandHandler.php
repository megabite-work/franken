<?php

declare(strict_types=1);

namespace App\MessageHandler\Command\V1\DeviceToken;

use App\Dto\Mobile\V1\DeviceToken\CreateDeviceTokenResultDto;
use App\Entity\DeviceToken;
use App\Message\Command\V1\DeviceToken\CreateDeviceTokenCommand;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final class CreateDeviceTokenCommandHandler
{
    public function __construct(
        private readonly EntityManagerInterface $em
    ) {}

    public function __invoke(CreateDeviceTokenCommand $command): CreateDeviceTokenResultDto
    {
        $deviceToken = (new DeviceToken())
            ->setToken($command->token)
            ->setPlatform($command->platform)
            ->setLanguage($command->language);

        $this->em->persist($deviceToken);
        $this->em->flush();

        return CreateDeviceTokenResultDto::fromEntity($deviceToken);
    }
}
