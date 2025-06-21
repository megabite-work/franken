<?php

declare(strict_types=1);

namespace App\Dto\Partner;

use App\Dto\Service\ServiceDto;
use App\Entity\User;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class PartnerDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: 'Korxona nomi yoki F.I.O.')]
        public ?string $fullName,
        #[OA\Property(type: 'array', items: new OA\Items(ref: new Model(type: ServiceDto::class)))]
        public ?array $services,
        #[OA\Property(type: 'integer', example: 100)]
        public ?int $acceptedCount = 0,
        #[OA\Property(type: 'integer', example: 100)]
        public ?int $rejectedCount = 0,
        #[OA\Property(type: 'float', example: 100)]
        public ?float $sum = 0,
        #[OA\Property(type: 'float', example: 100)]
        public ?float $commission = 0,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive = true,
    ) {}

    public static function forCreateAction(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                fullName: $entity->getFirstName(),
                services: ServiceDto::forPartnerServiceCollection($entity->getPartnerServices()),
                acceptedCount: 0,
                rejectedCount: 0,
                sum: 0,
                commission: 0,
                isActive: $entity->isPartnerActive(),
            )
            : null;
    }

    public static function forListAction(?User $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                fullName: $entity->getFirstName(),
                services: ServiceDto::forPartnerServiceCollection($entity->getPartnerServices()),
                acceptedCount: $entity->getPartnerAcceptedServiceRequestItemCount(),
                rejectedCount: $entity->getPartnerRejectedServiceRequestItemCount(),
                sum: $entity->getPartnerSummServiceRequestItem(),
                commission: $entity->getPartnerCommissionServiceRequestItem(),
                isActive: $entity->isPartnerActive(),
            )
            : null;
    }
}
