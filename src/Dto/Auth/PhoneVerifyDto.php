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
    groups: ['verify_code']
)]
final readonly class PhoneVerifyDto
{
    public function __construct(
        #[Groups(["verify_code", "check_code", "forgot"])]
        #[Assert\NotBlank(groups: ["verify_code", "check_code", "forgot"])]
        #[Assert\Regex(pattern: '/^(\+?[1-9]\d{1,14}$/', groups: ["verify_code", "check_code", "forgot"])]
        public string $phone = '+998991234567',
        #[Groups(["check_code"])]
        #[Assert\NotBlank(groups: ["check_code"])]
        #[Assert\Regex(pattern: '/^\d{4}$/', groups: ["check_code"])]
        #[Assert\Length(min: 4, max: 4, groups: ['check_code'])]
        public ?int $code = 5879,
    ) {}
}
