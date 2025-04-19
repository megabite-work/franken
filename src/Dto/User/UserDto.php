<?php

declare(strict_types=1);

namespace App\Dto\User;

use App\Dto\Identification\IdentificationDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\RealEstate\RealEstateDto;
use App\Dto\Service\ServiceDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Dto\UserCar\UserCarDto;
use App\Dto\UserTransaction\UserTransactionDto;
use App\Entity\User;

final readonly class UserDto
{
    public function __construct(
        public int $id = 1,
        public ?string $username = 'username',
        public ?string $phone = '+998901234567',
        public ?float $balance = 10000,
        public ?string $lang = 'uz',
        public ?string $role = USER::ROLE_USER,
        public ?array $realEstates = null,
        public ?array $realEstateAnnouncements = null,
        public ?array $userCars = null,
        public ?array $userCarAnnouncements = null,
        public ?array $services = null,
        public ?array $userTransactions = null,
        public ?object $identification = null,
        public ?bool $isIdentified = null,
        public ?array $bonus = null,
    ) {}

    public static function fromEntityFull(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                username: $entity->getUsername(),
                phone: $entity->getPhone(),
                balance: $entity->getBalance(),
                lang: $entity->getLang(),
                role: $entity->getRole(),
                realEstates: RealEstateDto::fromEntities($entity->getRealEstates()->toArray()),
                realEstateAnnouncements: RealEstateAnnouncementDto::fromEntities($entity->getRealEstateAnnouncements()->toArray()),
                userCars: UserCarDto::fromEntities($entity->getUserCars()->toArray()),
                userCarAnnouncements: UserCarAnnouncementDto::fromEntities($entity->getUserCarAnnouncements()->toArray()),
                services: ServiceDto::fromEntities($entity->getServices()->toArray()),
                userTransactions: UserTransactionDto::fromEntities($entity->getUserTransactions()->toArray()),
                identification: IdentificationDto::fromEntity($entity->getIdentification()),
                isIdentified: $entity->isIdentified(),
                bonus: $entity->getBonus(),
            )
            : null;
    }

    public static function forMe(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                username: $entity->getUsername(),
                phone: $entity->getPhone(),
                balance: $entity->getBalance(),
                lang: $entity->getLang(),
                role: $entity->getRole(),
                realEstates: RealEstateDto::fromEntities($entity->getRealEstates()->toArray()),
                realEstateAnnouncements: RealEstateAnnouncementDto::fromEntities($entity->getRealEstateAnnouncements()->toArray()),
                userCars: UserCarDto::fromEntities($entity->getUserCars()->toArray()),
                userCarAnnouncements: UserCarAnnouncementDto::fromEntities($entity->getUserCarAnnouncements()->toArray()),
                services: ServiceDto::fromEntities($entity->getServices()->toArray()),
                userTransactions: UserTransactionDto::fromEntities($entity->getUserTransactions()->toArray()),
                identification: IdentificationDto::fromEntity($entity->getIdentification()),
                isIdentified: $entity->isIdentified(),
                bonus: $entity->getBonus(),
            )
            : null;
    }

    public static function fromEntity(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                username: $entity->getUsername(),
                phone: $entity->getPhone(),
                balance: $entity->getBalance(),
                role: $entity->getRole(),
                bonus: $entity->getBonus(),
                isIdentified: $entity->isIdentified(),
            )
            : null;
    }

    public static function fromOperator(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                username: $entity->getUsername(),
                role: $entity->getRole(),
                phone: $entity->getPhone(),
            )
            : null;
    }
}
