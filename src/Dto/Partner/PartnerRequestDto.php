<?php

declare(strict_types=1);

namespace App\Dto\Partner;

use App\Entity\Service;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class PartnerRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\NotBlank(groups: ['create', 'update']),
                new Exists(Service::class, groups: ['create', 'update']),
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2, 3])]
        public array   $services,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'Korxona nomi yoki hamkor ism sharifi')]
        public string  $fullName,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 30, groups: ['create', 'update'])]
        #[Assert\Regex(
            pattern: '/^[a-zA-Z0-9_-]{3,20}$/',
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'string', example: 'login', nullable: true)]
        public string  $login,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[Assert\Length(min: 8, max: 64, groups: ['create', 'update'])]
        #[Assert\Regex(
            pattern: '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@#$%^&*()_+=!?]).{8,}$/',
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'string', example: 'P@assword25')]
        public ?string $password,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[Assert\EqualTo(propertyPath: 'password', groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'P@assword25')]
        public ?string $passwordConfirmation,
        #[Groups(['create', 'update'])]
        #[Assert\NotNull(groups: ['create', 'update'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool   $isActive = true,
    )
    {
    }
}
