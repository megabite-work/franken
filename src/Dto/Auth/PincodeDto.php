<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use App\Entity\User;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class PincodeDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Regex(pattern: '/^(\+?[1-9]\d{1,14})$/')]
        #[Exists(entity: User::class, field: 'phone')]
        public string $phone = '+998901234567',
        #[Assert\NotBlank]
        #[Assert\Regex(pattern: '/^\d{4}$/')]
        #[Assert\Length(min: 4, max: 4)]
        public ?string $pincode = '1234',
    ) {}
}
