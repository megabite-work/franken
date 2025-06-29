<?php

declare(strict_types=1);

namespace App\Dto\Partner;

use App\Dto\Staff\StaffDto;
use App\Dto\User\UserDto;
use App\Entity\ServiceRequestItem;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class PartnerServiceRequestItemDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: 'T5435872')]
        public ?string $slug,
        #[OA\Property(type: 'object', example: ['uz' => 'Fotoobzor', 'ru' => 'Фотосъемка', 'uzc' => 'Фотообзор'])]
        public ?array $serviceTitle,
        #[OA\Property(type: 'string', example: 'Toshkent shaxar, Shayhontoxur tumani, Chaman ko’chasi 33/7 uy')]
        public ?string $object,
        #[OA\Property(type: 'object', ref: new Model(type: UserDto::class))]
        public ?object $user,
        #[OA\Property(type: 'object', ref: new Model(type: StaffDto::class))]
        public ?object $moderator,
        #[OA\Property(type: 'string', enum: ServiceRequestItem::STATUSES, example: ServiceRequestItem::STATUS_IN_PROGRESS)]
        public ?string $status,
        #[OA\Property(type: 'string', example: 'Xizmat qimmatlik qildi', nullable: true)]
        public ?string $message,
        #[OA\Property(type: 'float', example: 10000, nullable: true)]
        public ?float $price,
        #[OA\Property(type: 'float', example: 20, nullable: true)]
        public ?float $commision,
        #[OA\Property(type: 'string', example: 'Kelishiladi', nullable: true)]
        public ?string $priceOption,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $acceptedAt,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $cancelledAt,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $rejectedAt,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $startedAt,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $endedAt,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $payedAt,
        #[OA\Property(type: 'float', example: 100)]
        public ?float $commission = 0,
    ) {}

    public static function fromEntity(?ServiceRequestItem $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                slug: $entity->getServiceRequest()->getSlug(),
                serviceTitle: $entity->getServiceTitle(),
                object: $entity->getServiceRequest()->getObject(),
                user: UserDto::fromEntity($entity->getServiceRequest()->getUser()),
                moderator: StaffDto::forAnnouncement($entity->getServiceRequest()->getModerator()),
                status: $entity->getStatus(),
                message: $entity->getMessage(),
                price: $entity->getPrice(),
                commision: $entity->getCommission(),
                priceOption: $entity->getPriceOption(),
                createdAt: $entity->getCreatedAt(),
                acceptedAt: $entity->getAcceptedAt(),
                cancelledAt: $entity->getCancelledAt(),
                rejectedAt: $entity->getRejectedAt(),
                startedAt: $entity->getStartedAt(),
                endedAt: $entity->getEndedAt(),
                payedAt: $entity->getPayedAt(),
                commission: $entity->getPartner()->getCommission(),
            )
            : null;
    }
}
