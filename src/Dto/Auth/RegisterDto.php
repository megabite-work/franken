<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use App\Entity\User;
use App\Entity\UserDevice;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueEntity(fields: ['phone'], entityClass: User::class, groups: ['register'])]
final readonly class RegisterDto
{
    public function __construct(
        #[Groups(['register'])]
        #[Assert\NotBlank(groups: ['register'])]
        #[Assert\Length(min: 3, max: 60, groups: ['register'])]
        #[OA\Property(type: 'string', example: 'firstName')]
        public string $firstName,
        #[Groups(['register'])]
        #[Assert\NotBlank(groups: ['register'])]
        #[Assert\Length(min: 3, max: 60, groups: ['register'])]
        #[OA\Property(type: 'string', example: 'lastName')]
        public string $lastName,
        #[Groups(['register'])]
        #[Assert\NotBlank(groups: ['register'])]
        #[Assert\Regex(pattern: '/^(\+?998)?(90|91|93|94|95|97|87|88|99|33|50|55|77|98|70|71)\d{7}$/', groups: ['register'])]
        #[OA\Property(type: 'string', example: '998901234567')]
        public string $phone,
        #[Groups(['register'])]
        #[Assert\NotBlank(groups: ['register'])]
        #[Assert\Length(min: 8, max: 64, groups: ['register'])]
        #[Assert\Regex(
            pattern: '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@#$%^&*()_+=!?]).{8,}$/',
            groups: ['register']
        )]
        #[OA\Property(type: 'string', example: 'P@assword25')]
        public string $password,
        #[Groups(['register'])]
        #[Assert\NotBlank(groups: ['register'])]
        #[Assert\EqualTo(propertyPath: 'password', groups: ['register'])]
        #[OA\Property(type: 'string', example: 'P@assword25')]
        public string $passwordConfirmation,
        #[Groups(['register'])]
        #[Assert\NotBlank(groups: ['register'])]
        #[Exists(UserDevice::class, field: 'deviceToken', groups: ['register'])]
        #[OA\Property(type: 'string', example: 'deviceToken')]
        public ?string $deviceToken = null,
    ) {
    }
}
