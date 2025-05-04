<?php

declare(strict_types=1);

namespace App\Dto\UserDevice;

use App\Entity\User;
use App\Entity\UserDevice;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueEntity(
    'deviceToken',
    message: 'This device is already registered',
    entityClass: UserDevice::class,
)]
final readonly class UserDeviceRequestDto
{
    public function __construct(
        #[Assert\NotBlank]
        public string $deviceToken,
        #[Assert\NotBlank]
        #[Assert\Choice(choices: ["ios", "android", "web"])]
        public string $deviceType,
        #[Assert\NotBlank]
        #[Assert\Choice(choices: User::ALL_LANGUAGES)]
        public ?string $lang = User::LANGUAGE_UZBEK_LATIN,
    ) {}
}
