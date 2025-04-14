<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueEntity(fields: ['username'], message: 'Bunday foydalanuvchi mavjud', entityClass: 'App\Entity\User')]
#[UniqueEntity(fields: ['phone'], message: 'Bunday foydalanuvchi mavjud', entityClass: 'App\Entity\User')]
final readonly class RegisterDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(min: 3, max: 30)]
        #[Assert\Regex(
            pattern: '/^[a-zA-Z0-9_-]{3,20}$/',
            message: "Username kamida 3 ta belgidan iborat bo'lishi, katta-kichik harflar, raqamlar, pastki chiziq hamda tire dan iborat bo'lishi kerak."
        )]
        public string $username = 'username',
        #[Assert\NotBlank]
        #[Assert\Regex(pattern: '/^(\+?[1-9]\d{1,14})$/', message: 'Telefon raqam noto‘g‘ri kiritildi')]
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
        public string $passwordConfirmation = 'P@assword25',
        #[Assert\NotBlank(allowNull: true)]
        #[Assert\Choice(choices: ['uz', 'ru', 'en'], message: 'Tilni tanlang')]
        public ?string $lang = 'uz',
    ) {}
}
