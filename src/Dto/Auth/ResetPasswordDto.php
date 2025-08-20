<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use App\Entity\User;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ResetPasswordDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Regex(pattern: '/^(\+?998)?(90|91|93|94|95|97|87|88|99|33|50|55|77|98|70|71)\d{7}$/')]
        #[Exists(entity: User::class, field: 'phone')]
        #[OA\Property(type: 'string', example: '998901234567')]
        public string $phone,
        #[Assert\NotBlank]
        #[Assert\Length(min: 8, max: 64)]
        #[Assert\Regex(
            pattern: '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@#$%^&*()_+=!?]).{8,}$/',
        )]
        #[OA\Property(type: 'string', example: 'P@assword25')]
        public string $password,
        #[Assert\NotBlank]
        #[Assert\EqualTo(propertyPath: 'password')]
        #[OA\Property(type: 'string', example: 'P@assword25')]
        public string $passwordConfirmation,
    ) {
    }
}
