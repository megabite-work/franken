<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use App\Entity\User;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ResetPasswordDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Regex(pattern: '/^(\+?[1-9]\d{1,14})$/', message: 'Telefon raqam noto\'g\'ri kiritildi')]
        #[Exists(entity: User::class, field: 'phone')]
        public string $phone = '+998901234567',
        #[Assert\NotBlank]
        #[Assert\Length(min: 8, max: 64)]
        #[Assert\Regex(
            pattern: '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@#$%^&*()_+=!?]).{8,}$/',
            message: "Parol kamida 8 ta belgidan iborat bo‘lishi, katta-kichik harflar, raqam va maxsus belgilarni ([@#$%^&*()_+=!?]) o‘z ichiga olishi kerak."
        )]
        public string $password = 'P@assword25',
        #[Assert\NotBlank]
        #[Assert\EqualTo(propertyPath: 'password', message: 'Parollar bir xil emas')]
        public string $passwordConfimation = 'P@assword25',
    ) {}
}
