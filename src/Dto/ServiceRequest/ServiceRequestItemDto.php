<?php

declare(strict_types=1);

namespace App\Dto\ServiceRequest;

use App\Dto\Partner\PartnerDto;
use App\Entity\ServiceRequestItem;
use Doctrine\Common\Collections\Collection;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class ServiceRequestItemDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'object', example: ['uz' => 'Fotoobzor', 'ru' => 'Фотосъемка', 'uzc' => 'Фотообзор'])]
        public ?array $serviceTitle,
        #[OA\Property(type: 'string', enum: ServiceRequestItem::STATUSES, example: ServiceRequestItem::STATUS_IN_PROGRESS)]
        public ?string $status,
        #[OA\Property(type: 'string', example: 'Jarayonda')]
        public ?string $statusName,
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
        #[OA\Property(type: 'object', ref: new Model(type: PartnerDto::class))]
        public ?object $partner,
    ) {}

    public static function fromEntity(?ServiceRequestItem $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                serviceTitle: $entity->getServiceTitle(),
                status: $entity->getStatus(),
                statusName: $entity->getStatusName(),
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
                partner: PartnerDto::forCreateAction($entity->getPartner()),
            )
            : null;
    }

    public static function fromCollection(Collection $items): array
    {
        return $items->map(fn(ServiceRequestItem $item) => ServiceRequestItemDto::fromEntity($item))->toArray();
    }
}
