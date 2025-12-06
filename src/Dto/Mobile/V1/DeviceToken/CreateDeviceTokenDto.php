<?php

declare(strict_types=1);

namespace App\Dto\Mobile\V1\DeviceToken;

use App\Entity\DeviceToken;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueEntity(
    fields: ['token'],
    message: 'This device token is already registered.',
    entityClass: DeviceToken::class,
    ignoreNull: true,
    repositoryMethod: 'findByToken',
)]
final class CreateDeviceTokenDto
{
    public function __construct(
        #[Assert\NotBlank()]
        #[Assert\Length(max: 255)]
        public string $token,
        #[Assert\NotBlank()]
        #[Assert\Choice(choices: ['ios', 'android'])]
        public string $platform,
        #[Assert\NotBlank()]
        #[Assert\Choice(choices: ['uz', 'ru', 'uzc'])]
        public string $language,
    ) {}
}
