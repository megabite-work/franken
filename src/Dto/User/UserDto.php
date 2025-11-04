<?php

declare(strict_types=1);

namespace App\Dto\User;

use App\Dto\Identification\IdentificationDto;
use App\Entity\User;
use App\Enum\UserLanguage;
use App\Enum\UserRole;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class UserDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: 'firstName')]
        public ?string $firstName,
        #[OA\Property(type: 'string', example: 'lastName')]
        public ?string $lastName,
        #[OA\Property(type: 'string', example: 'fullName')]
        public ?string $fullName,
        #[OA\Property(type: 'string', example: '+998901234567')]
        public ?string $phone,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $balance,
        #[OA\Property(type: 'integer', example: 2)]
        public ?int $estateCount,
        #[OA\Property(type: 'integer', example: 3)]
        public ?int $announcementCount,
        #[OA\Property(type: 'string', enum: UserLanguage::class)]
        public ?UserLanguage $lang,
        #[OA\Property(type: 'string', enum: UserRole::class)]
        public ?UserRole $role,
        #[OA\Property(type: 'object', example: ['view' => 3, 'post' => 1])]
        public ?array $bonus,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isIdentified,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isFirstAnnouncement,
        #[OA\Property(type: 'object', ref: new Model(type: IdentificationDto::class))]
        public ?object $identification = null,
    ) {}

    public static function forMe(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                firstName: $entity->getFirstName(),
                lastName: $entity->getLastName(),
                fullName: $entity->getFullName(),
                phone: $entity->getPhone(),
                balance: $entity->getBalance(),
                estateCount: $entity->getEstateCount(),
                announcementCount: $entity->getAnnouncementCount(),
                lang: $entity->getLang(),
                role: $entity->getRole(),
                bonus: $entity->getBonus(),
                isIdentified: $entity->isIdentified(),
                isFirstAnnouncement: $entity->isFirstAnnouncement(),
                identification: IdentificationDto::fromEntity($entity->getIdentification()),
            )
            : null;
    }

    public static function fromEntity(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                firstName: $entity->getFirstName(),
                lastName: $entity->getLastName(),
                fullName: $entity->getFullName(),
                phone: $entity->getPhone(),
                balance: $entity->getBalance(),
                role: $entity->getRole(),
                lang: $entity->getLang(),
                bonus: $entity->getBonus(),
                isIdentified: $entity->isIdentified(),
                isFirstAnnouncement: $entity->isFirstAnnouncement(),
                identification: null,
                estateCount: null,
                announcementCount: null,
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
                fullName: $entity->getFullName(),
                phone: $entity->getPhone(),
                balance: null,
                estateCount: null,
                announcementCount: null,
                role: null,
                lang: null,
                bonus: null,
                isIdentified: null,
                identification: null,
                isFirstAnnouncement: null,
            )
            : null;
    }
}
