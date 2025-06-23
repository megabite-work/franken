<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use App\Entity\User;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class PincodeDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Regex(pattern: '/^(\+?[1-9]\d{1,14})$/')]
        #[Exists(entity: User::class, field: 'phone')]
        #[OA\Property(type: 'string', example: '+998901234567')]
        public string $phone,
        #[Assert\NotBlank]
        #[Assert\Regex(pattern: '/^\d{4}$/')]
        #[Assert\Length(min: 4, max: 4)]
        #[OA\Property(type: 'string', example: '1234')]
        public ?string $pincode,
    ) {
    }
}
