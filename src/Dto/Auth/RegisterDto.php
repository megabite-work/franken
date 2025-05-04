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

// #[UniqueEntity(fields: ['username'], message: 'Bunday foydalanuvchi mavjud', entityClass: User::class, groups: ['client', 'admin'])]
#[UniqueEntity(fields: ['phone'], message: 'Bunday foydalanuvchi mavjud', entityClass: User::class, groups: ['client', 'admin'])]
final readonly class RegisterDto
{
    public function __construct(
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(groups: ['client', 'admin'])]
        #[Assert\Length(min: 3, max: 60, groups: ['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'firstName')]
        public string $firstName,
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(groups: ['client', 'admin'])]
        #[Assert\Length(min: 3, max: 60, groups: ['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'lastName')]
        public string $lastName,
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(groups: ['client', 'admin'])]
        #[Assert\Regex(pattern: '/^(\+?[1-9]\d{1,14})$/', message: 'Telefon raqam noto‘g‘ri kiritildi', groups: ['client', 'admin'])]
        #[OA\Property(type: 'string', example: '+998901234567')]
        public string $phone,
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(groups: ['client', 'admin'])]
        #[Assert\Length(min: 8, max: 64, groups: ['client', 'admin'])]
        #[Assert\Regex(
            pattern: '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@#$%^&*()_+=!?]).{8,}$/',
            message: "Parol kamida 8 ta belgidan iborat bo‘lishi, katta-kichik harflar, raqam va maxsus belgilarni ([@#$%^&*()_+=!?]) o‘z ichiga olishi kerak.",
            groups: ['client', 'admin']
        )]
        #[OA\Property(type: 'string', example: 'P@assword25')]
        public string $password,
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(groups: ['client', 'admin'])]
        #[Assert\EqualTo(propertyPath: 'password', message: 'Parollar bir xil emas', groups: ['client', 'admin'])]
        #[OA\Property(type: 'string', example: 'P@assword25')]
        public string $passwordConfirmation,
        #[Groups(['client'])]
        #[Assert\NotBlank(groups: ['client'])]
        #[Exists(UserDevice::class, field: 'deviceToken', groups: ['client'])]
        #[OA\Property(type: 'string', example: 'deviceToken')]
        public ?string $deviceToken = null,
        #[Groups(['client', 'admin'])]
        #[Assert\NotBlank(allowNull: true, groups: ['client', 'admin'])]
        #[Assert\Length(min: 3, max: 30, groups: ['client', 'admin'])]
        #[Assert\Regex(
            pattern: '/^[a-zA-Z0-9_-]{3,20}$/',
            message: "Username kamida 3 ta belgidan iborat bo'lishi, katta-kichik harflar, raqamlar, pastki chiziq hamda tire dan iborat bo'lishi kerak.",
            groups: ['client', 'admin']
        )]
        #[OA\Property(type: 'string', example: 'username', nullable: true)]
        public ?string $username = null,
        #[Groups(['admin'])]
        #[Assert\NotBlank(allowNull: true, groups: ['admin'])]
        #[Assert\Choice(choices: User::ALL_LANGUAGES, message: 'Tilni tanlang', groups: ['admin'])]
        #[OA\Property(type: 'string', example: User::LANGUAGE_UZBEK_LATIN)]
        public ?string $lang = User::LANGUAGE_UZBEK_LATIN,
        #[Groups(['admin'])]
        #[Assert\NotBlank(groups: ['admin'])]
        #[Assert\Choice(choices: [User::ROLE_ADMIN, User::ROLE_OPERATOR], message: 'Roleni tanlang', groups: ['admin'])]
        #[OA\Property(type: 'string', example: User::ROLE_OPERATOR)]
        public ?string $role = User::ROLE_OPERATOR,
    ) {}
}
