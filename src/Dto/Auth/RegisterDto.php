<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use App\Entity\User;
use App\Entity\UserDevice;
use App\Validator\Exists;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

// #[UniqueEntity(fields: ['username'], message: 'Bunday foydalanuvchi mavjud', entityClass: User::class)]
#[UniqueEntity(fields: ['phone'], message: 'Bunday foydalanuvchi mavjud', entityClass: User::class)]
final readonly class RegisterDto
{
    public function __construct(
        #[Groups(['client'])]
        #[Assert\NotBlank(groups: ['client'])]
        #[Exists(UserDevice::class, field: 'deviceToken', groups: ['client'])]
        public ?string $deviceToken = 'deviceToken',
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(allowNull: true,groups: ['client', 'admin'])]
        #[Assert\Length(min: 3, max: 30, groups: ['client', 'admin'])]
        #[Assert\Regex(
            pattern: '/^[a-zA-Z0-9_-]{3,20}$/',
            message: "Username kamida 3 ta belgidan iborat bo'lishi, katta-kichik harflar, raqamlar, pastki chiziq hamda tire dan iborat bo'lishi kerak.",
            groups: ['client', 'admin']
        )]
        public ?string $username = null,
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(groups: ['client', 'admin'])]
        #[Assert\Length(min: 3, max: 60, groups: ['client', 'admin'])]
        public string $firstName = 'firstName',
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(groups: ['client', 'admin'])]
        #[Assert\Length(min: 3, max: 60, groups: ['client', 'admin'])]
        public string $lastName = 'lastName',
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(groups: ['client', 'admin'])]
        #[Assert\Regex(pattern: '/^(\+?[1-9]\d{1,14})$/', message: 'Telefon raqam noto‘g‘ri kiritildi', groups: ['client', 'admin'])]
        public string $phone = '+998901234567',
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(groups: ['client', 'admin'])]
        #[Assert\Length(min: 8, max: 64, groups: ['client', 'admin'])]
        #[Assert\Regex(
            pattern: '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@#$%^&*()_+=!?]).{8,}$/',
            message: "Parol kamida 8 ta belgidan iborat bo‘lishi, katta-kichik harflar, raqam va maxsus belgilarni ([@#$%^&*()_+=!?]) o‘z ichiga olishi kerak.",
            groups: ['client', 'admin']
        )]
        public string $password = 'P@assword25',
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(groups: ['client', 'admin'])]
        #[Assert\EqualTo(propertyPath: 'password', message: 'Parollar bir xil emas', groups: ['client', 'admin'])]
        public string $passwordConfirmation = 'P@assword25',
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(allowNull: true, groups: ['client', 'admin'])]
        #[Assert\Choice(choices: User::ALL_LANGUAGES, message: 'Tilni tanlang', groups: ['client', 'admin'])]
        public ?string $lang = 'uz',
        #[Groups(['admin'])]
        #[Assert\NotBlank(groups: ['admin'])]
        #[Assert\Choice(choices: [User::ROLE_ADMIN, User::ROLE_OPERATOR], message: 'Roleni tanlang', groups: ['admin'])]
        public ?string $role = User::ROLE_OPERATOR,
    ) {}
}
