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
        public ?int $id,
        #[OA\Property(type: 'string', example: 'username')]
        public ?string $username,
        #[OA\Property(type: 'string', example: 'firstName')]
        public ?string $firstName,
        #[OA\Property(type: 'string', example: 'lastName')]
        public ?string $lastName,
        #[OA\Property(type: 'string', example: '+998901234567')]
        public ?string $phone,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $balance,
        #[OA\Property(type: 'string', example: User::LANGUAGE_UZBEK_LATIN)]
        public ?string $lang,
        #[OA\Property(type: 'integer', example: USER::ROLE_USER)]
        public ?string $role,
        #[OA\Property(type: 'object', example: ['view' => User::DEFAULT_VIEW_COUNT, 'post' => User::DEFAULT_POST_COUNT])]
        public ?array $bonus,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isIdentified,
        #[OA\Property(type: 'integer', example: 2)]
        public ?int $realEstateCount = null,
        #[OA\Property(type: 'integer', example: 2)]
        public ?int $userCarCount = null,
        #[OA\Property(type: 'integer', example: 2)]
        public ?int $realEstateAnnouncementCount = null,
        #[OA\Property(type: 'integer', example: 2)]
        public ?int $userCarAnnouncementCount = null,
        public ?object $identification = null,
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
                bonus: $entity->getBonus(),
                isIdentified: $entity->isIdentified(),
                realEstates: RealEstateDto::fromEntities($entity->getRealEstates()->toArray()),
                realEstateAnnouncements: RealEstateAnnouncementDto::fromEntities($entity->getRealEstateAnnouncements()->toArray()),
                userCars: UserCarDto::fromEntities($entity->getUserCars()->toArray()),
                userCarAnnouncements: UserCarAnnouncementDto::fromEntities($entity->getUserCarAnnouncements()->toArray()),
                userTransactions: UserTransactionDto::fromEntities($entity->getUserTransactions()->toArray()),
                identification: IdentificationDto::fromEntity($entity->getIdentification()),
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
                bonus: $entity->getBonus(),
                isIdentified: $entity->isIdentified(),
                identification: IdentificationDto::fromEntity($entity->getIdentification()),
                realEstateCount: $entity->getRealEstates()->count(),
                userCarCount: $entity->getUserCars()->count(),
                realEstateAnnouncementCount: $entity->getRealEstateAnnouncements()->count(),
                userCarAnnouncementCount: $entity->getUserCarAnnouncements()->count(),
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
                bonus: $entity->getBonus(),
                isIdentified: $entity->isIdentified(),
                realEstates: RealEstateDto::fromEntities($entity->getRealEstates()->toArray()),
                realEstateAnnouncements: RealEstateAnnouncementDto::fromEntities($entity->getRealEstateAnnouncements()->toArray()),
                userCars: UserCarDto::fromEntities($entity->getUserCars()->toArray()),
                userCarAnnouncements: UserCarAnnouncementDto::fromEntities($entity->getUserCarAnnouncements()->toArray()),
                identification: IdentificationDto::fromEntity($entity->getIdentification()),
                userTransactions: null,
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
                lang: $entity->getLang(),
                bonus: $entity->getBonus(),
                isIdentified: $entity->isIdentified(),
                identification: null,
                realEstates: null,
                realEstateAnnouncements: null,
                userCars: null,
                userCarAnnouncements: null,
                userTransactions: null,
            )
            : null;
    }

    public static function forShowContact(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                firstName: $entity->getFirstName(),
                lastName: $entity->getLastName(),
                phone: $entity->getPhone(),
                username: null,
                balance: null,
                role: null,
                lang: null,
                bonus: null,
                isIdentified: null,
                identification: null,
                realEstates: null,
                realEstateAnnouncements: null,
                userCars: null,
                userCarAnnouncements: null,
                userTransactions: null,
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
                phone: null,
                balance: null,
                role: null,
                lang: null,
                bonus: null,
                isIdentified: null,
                identification: null,
                realEstates: null,
                realEstateAnnouncements: null,
                userCars: null,
                userCarAnnouncements: null,
                userTransactions: null,
            )
            : null;
    }
}
