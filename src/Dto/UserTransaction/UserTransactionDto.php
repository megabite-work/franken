<?php

declare(strict_types=1);

namespace App\Dto\UserTransaction;

use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Tariff\TariffDto;
use App\Dto\User\UserDto;
use App\Entity\UserTransaction;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class UserTransactionDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: UserTransaction::INPUT)]
        public ?string $type,
        #[OA\Property(type: 'object', example: ['uz' => 'Kirim', 'ru' => 'Пополнение', 'uzc' => 'Replenishment'])]
        public ?array $typeName,
        #[OA\Property(type: 'object', example: ['uz' => 'Karta orqali', 'ru' => 'По карте', 'uzc' => 'Карта орқали'])]
        public ?array $why,
        #[OA\Property(type: 'string', example: 'Ekonom')]
        public ?string $whyIdentifier,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $inputAmount,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $outputAmount,
        #[OA\Property(type: 'string', example: UserTransaction::STATUS_SUCCESS)]
        public ?string $status,
        #[OA\Property(type: 'object', example: ['uz' => 'Muvaffaqiyatli', 'ru' => 'Успешно', 'uzc' => 'Successful'])]
        public ?array $statusName,
        #[OA\Property(type: 'object', ref: new Model(type: TariffDto::class))]
        public ?object $tariff,
        #[OA\Property(type: 'object', ref: new Model(type: AnnouncementDto::class))]
        public ?object $announcement,
        #[OA\Property(type: 'object', ref: new Model(type: UserDto::class))]
        public ?object $user,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
    ) {}

    public static function fromEntity(?UserTransaction $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                type: $entity->getType(),
                typeName: $entity->getTypeName(),
                why: $entity->getWhy(),
                whyIdentifier: $entity->getWhyIdentifier(),
                inputAmount: $entity->getType() === UserTransaction::INPUT ? $entity->getAmount() : null,
                outputAmount: $entity->getType() !== UserTransaction::INPUT ? $entity->getAmount() : null,
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
                createdAt: $entity->getCreatedAt(),
                user: UserDto::forShowContact($entity->getUser()),
                tariff: TariffDto::fromEntity($entity->getTariff()),
                announcement: AnnouncementDto::forCustomer($entity->getAnnouncement()),
            )
            : null;
    }

    public static function fromEntities(?array $entities): ?array
    {
        return $entities
            ? \array_map(
                fn(UserTransaction $entity) => self::fromEntity($entity),
                $entities
            )
            : null;
    }
}
