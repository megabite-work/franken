<?php

declare(strict_types=1);

namespace App\Dto\Partner;

use App\Dto\Service\ServiceDto;
use App\Entity\Partner;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class PartnerDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int    $id,
        #[OA\Property(type: 'string', example: 'login')]
        public ?string $login,
        #[OA\Property(type: 'string', example: 'Korxona nomi yoki F.I.O.')]
        public ?string $fullName,
        #[OA\Property(type: 'array', items: new OA\Items(ref: new Model(type: ServiceDto::class)))]
        public ?array  $services,
        #[OA\Property(type: 'integer', example: 100)]
        public ?int    $count = 0,
        #[OA\Property(type: 'integer', example: 100)]
        public ?int    $acceptedCount = 0,
        #[OA\Property(type: 'integer', example: 100)]
        public ?int    $rejectedCount = 0,
        #[OA\Property(type: 'float', example: 100)]
        public ?float  $sum = 0,
        #[OA\Property(type: 'float', example: 100)]
        public ?float  $commission = 0,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool   $isActive = true,
    ) {}

    public static function forCreateAction(?Partner $entity): ?self
    {
        return $entity
            ? new self(
                id: $entity->getId(),
                login: $entity->getLogin(),
                fullName: $entity->getFullName(),
                services: ServiceDto::forPartnerServiceCollection($entity->getPartnerServices()),
                count: 0,
                acceptedCount: 0,
                rejectedCount: 0,
                sum: 0,
                commission: 0,
                isActive: $entity->isActive(),
            )
            : null;
    }

    public static function forRequestItems(?Partner $entity): ?self
    {
        return $entity
            ? new self(
                id: $entity->getId(),
                login: null,
                fullName: $entity->getFullName(),
                services: [],
                count: 0,
                acceptedCount: 0,
                rejectedCount: 0,
                sum: 0,
                commission: 0,
                isActive: $entity->isActive(),
            )
            : null;
    }

    public static function forListAction(?Partner $entity): ?self
    {
        return $entity
            ? new self(
                id: $entity->getId(),
                login: $entity->getLogin(),
                fullName: $entity->getFullName(),
                services: ServiceDto::forPartnerServiceCollection($entity->getPartnerServices()),
                count: $entity->getPartnerServiceRequestItemCount(),
                acceptedCount: $entity->getPartnerAcceptedServiceRequestItemCount(),
                rejectedCount: $entity->getPartnerRejectedServiceRequestItemCount(),
                sum: $entity->getPartnerSummServiceRequestItem(),
                commission: $entity->getPartnerCommissionServiceRequestItem(),
                isActive: $entity->isActive(),
            )
            : null;
    }

    public static function forModeratorAction(?Partner $entity): ?self
    {
        return $entity
            ? new self(
                id: $entity->getId(),
                login: $entity->getLogin(),
                fullName: $entity->getFullName(),
                isActive: $entity->isActive(),
                services: null,
                count: null,
                acceptedCount: null,
                rejectedCount: null,
                sum: null,
                commission: null,
            )
            : null;
    }
}
