<?php

declare(strict_types=1);

namespace App\Dto\UserDevice;

use App\Entity\User;
use App\Entity\UserDevice;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserDeviceQueryDto
{
    public function __construct(
        #[Assert\Choice(choices: ['ios', 'android', 'web'])]
        public ?string $deviceType = null,
        #[Exists(entity: UserDevice::class, field: 'deviceToken')]
        public ?string $deviceToken = null,
        #[Exists(entity: User::class)]
        public ?int $userId = null,
    ) {
    }
}
