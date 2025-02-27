<?php

declare(strict_types=1);

namespace App\Dto\UserDevice;

use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserDeviceQueryDto
{
    public function __construct(
        #[Assert\Choice(choices: ["ios", "android", "web"])]
        public ?string $deviceType = null,
        #[Exists(entity: 'App\Entity\User', field: 'id')]
        public ?int $userId = null,
    ) {}
}
