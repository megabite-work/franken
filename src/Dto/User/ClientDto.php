<?php

declare(strict_types=1);

namespace App\Dto\User;

use App\Entity\User;
use OpenApi\Attributes as OA;

final readonly class ClientDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: 'fullName')]
        public ?string $fullName,
        #[OA\Property(type: 'string', example: '+998901234567')]
        public ?string $phone,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $balance,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $usedBalance,
        #[OA\Property(type: 'int', example: 10)]
        public ?int $announcementCount,
        #[OA\Property(type: 'int', example: 10)]
        public ?int $announcementAccessCount,
        #[OA\Property(type: 'int', example: 10)]
        public ?int $userTariffCount,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isIdentified,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isEnabledPushNotification,
        #[OA\Property(type: 'datetime', example: '2023-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
    ) {}

    public static function fromEntity(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                fullName: $entity->getFullName(),
                phone: $entity->getPhone(),
                balance: $entity->getBalance(),
                usedBalance: $entity->getUsedBalance(),
                announcementCount: $entity->getAnnouncementCount(),
                announcementAccessCount: $entity->getAnnouncementAccessCount(),
                userTariffCount: $entity->getUserTariffCount(),
                isIdentified: $entity->isIdentified(),
                isEnabledPushNotification: $entity->isEnabledPushNotification(),
                createdAt: $entity->getCreatedAt(),
            )
            : null;
    }
}
