<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueEntity(
    fields: ['phone'],
    message: 'Bunday foydalanuvchi mavjud',
    errorPath: 'phone',
    entityClass: 'App\Entity\User',
    groups: ['verify']
)]
final readonly class PhoneVerifyDto
{
    public function __construct(
        #[Groups(["verify", "check", "forgot"])]
        #[Assert\NotBlank(groups: ["verify", "check", "forgot"])]
        #[Assert\Regex(pattern: '/^(\+?[1-9]\d{1,14})$/', groups: ["verify", "check", "forgot"])]
        public string $phone = '+998901234567',
        #[Groups(["check"])]
        #[Assert\NotBlank(groups: ["check"])]
        #[Assert\Regex(pattern: '/^\d{4}$/', groups: ["check"])]
        #[Assert\Length(min: 4, max: 4, groups: ['check'])]
        public ?int $code = 5879,
    ) {}
}
