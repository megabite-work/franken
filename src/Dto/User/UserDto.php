<?php

declare(strict_types=1);

namespace App\Dto\User;

use App\Dto\Identification\IdentificationDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\RealEstate\RealEstateDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Dto\UserCar\UserCarDto;
use App\Dto\UserTransaction\UserTransactionDto;
use App\Entity\User;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class UserDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id = null,
        #[OA\Property(type: 'string', example: 'username')]
        public ?string $username = null,
        #[OA\Property(type: 'string', example: 'firstName')]
        public ?string $firstName = null,
        #[OA\Property(type: 'string', example: 'lastName')]
        public ?string $lastName = null,
        #[OA\Property(type: 'string', example: '+998901234567')]
        public ?string $phone = null,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $balance = null,
        #[OA\Property(type: 'string', example: User::LANGUAGE_UZBEK_LATIN)]
        public ?string $lang = null,
        #[OA\Property(type: 'integer', example: USER::ROLE_USER)]
        public ?string $role = null,
        public ?object $identification = null,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isIdentified = null,
        #[OA\Property(type: 'object', example: ['view' => User::DEFAULT_VIEW_COUNT, 'post' => User::DEFAULT_POST_COUNT])]
        public ?array $bonus = null,
        public ?array $realEstates = null,
        public ?array $realEstateAnnouncements = null,
        public ?array $userCars = null,
        public ?array $userCarAnnouncements = null,
        public ?array $userTransactions = null,
    ) {}

    public static function fromEntityFull(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                username: $entity->getUsername(),
                firstName: $entity->getFirstName(),
                lastName: $entity->getLastName(),
                phone: $entity->getPhone(),
                balance: $entity->getBalance(),
                lang: $entity->getLang(),
                role: $entity->getRole(),
                realEstates: RealEstateDto::fromEntities($entity->getRealEstates()->toArray()),
                realEstateAnnouncements: RealEstateAnnouncementDto::fromEntities($entity->getRealEstateAnnouncements()->toArray()),
                userCars: UserCarDto::fromEntities($entity->getUserCars()->toArray()),
                userCarAnnouncements: UserCarAnnouncementDto::fromEntities($entity->getUserCarAnnouncements()->toArray()),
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
                firstName: $entity->getFirstName(),
                lastName: $entity->getLastName(),
                phone: $entity->getPhone(),
                balance: $entity->getBalance(),
                lang: $entity->getLang(),
                role: $entity->getRole(),
                identification: IdentificationDto::fromEntity($entity->getIdentification()),
                isIdentified: $entity->isIdentified(),
                bonus: $entity->getBonus(),
            )
            : null;
    }

    public static function forProfile(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                username: $entity->getUsername(),
                firstName: $entity->getFirstName(),
                lastName: $entity->getLastName(),
                phone: $entity->getPhone(),
                balance: $entity->getBalance(),
                lang: $entity->getLang(),
                role: $entity->getRole(),
                realEstates: RealEstateDto::fromEntities($entity->getRealEstates()->toArray()),
                realEstateAnnouncements: RealEstateAnnouncementDto::fromEntities($entity->getRealEstateAnnouncements()->toArray()),
                userCars: UserCarDto::fromEntities($entity->getUserCars()->toArray()),
                userCarAnnouncements: UserCarAnnouncementDto::fromEntities($entity->getUserCarAnnouncements()->toArray()),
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
                firstName: $entity->getFirstName(),
                lastName: $entity->getLastName(),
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
                firstName: $entity->getFirstName(),
                lastName: $entity->getLastName(),
                role: $entity->getRole(),
                phone: $entity->getPhone(),
            )
            : null;
    }
}
