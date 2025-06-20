<?php

declare(strict_types=1);

namespace App\Dto\ServiceRequest;

use App\Entity\ServiceRequestItem;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ServiceRequestItemUpdateDto
{
    public function __construct(
        #[Groups(['update'])]
        #[Assert\NotBlank(groups: ['update'])]
        #[Assert\Choice(choices: [ServiceRequestItem::STATUS_ACCEPTED, ServiceRequestItem::STATUS_CANCELLED], groups: ['update'])]
        #[Assert\Choice(choices: [ServiceRequestItem::STATUS_IN_PROGRESS, ServiceRequestItem::STATUS_CANCELLED, ServiceRequestItem::STATUS_COMPLETED, ServiceRequestItem::STATUS_PAYED], groups: ['update'])]
        #[OA\Property(type: 'string', example: ServiceRequestItem::STATUS_ACCEPTED, enum: ServiceRequestItem::STATUSES)]
        public string $status,
        #[Groups(['update'])]
        #[Assert\Length(max: 1000, groups: ['update'])]
        #[OA\Property(type: 'string', example: 'Xizmat qimmatlik qildi', nullable: true)]
        public ?string $message,
        #[Groups(['update'])]
        #[Assert\PositiveOrZero(groups: ['update'])]
        #[OA\Property(type: 'number', example: 100.0, nullable: true)]
        public ?float $price,
    ) {}
}
