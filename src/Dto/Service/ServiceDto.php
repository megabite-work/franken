<?php

declare(strict_types=1);

namespace App\Dto\Service;

use App\Entity\PartnerService;
use App\Entity\Service;
use App\Enum\AnnouncementType;
use Doctrine\Common\Collections\Collection;
use OpenApi\Attributes as OA;

final readonly class ServiceDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', enum: AnnouncementType::class, example: AnnouncementType::ESTATE->value)]
        public ?AnnouncementType $announcementType,
        #[OA\Property(type: 'object', example: ['uz' => 'xizmat', 'ru' => 'сервис', 'uzc' => 'хизмат'])]
        public ?array $title,
        #[OA\Property(type: 'string', format: 'uri', example: 'https://via.placeholder.com/150')]
        public ?string $image,
        #[OA\Property(type: 'object', example: ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'])]
        public ?array $description,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $price,
        #[OA\Property(type: 'string', example: 'Kelishiladi', nullable: true)]
        public ?string $priceOption,
        #[OA\Property(type: 'string', example: Service::TYPE_MANAGEMENT, enum: Service::TYPES)]
        public ?string $type,
        #[OA\Property(type: 'string', example: 'Boshqarish va saqlash', nullable: true)]
        public ?string $typeName,
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $sort,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive,
    ) {
    }

    public static function fromEntity(?Service $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                announcementType: $entity->getAnnouncementType(),
                title: $entity->getTitle(),
                image: $entity->getImage(),
                description: $entity->getDescription(),
                price: $entity->getPrice(),
                priceOption: $entity->getPriceOption(),
                type: $entity->getType(),
                typeName: $entity->getTypeName(),
                sort: $entity->getSort(),
                isActive: $entity->isActive(),
            )
            : null;
    }

    public static function forAnnouncementDashboard(?Service $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                announcementType: $entity->getAnnouncementType(),
                title: $entity->getTitle(),
                image: null,
                description: null,
                price: null,
                priceOption: null,
                type: null,
                typeName: null,
                sort: null,
                isActive: null,
            )
            : null;
    }

    public static function forPartnerServiceCollection(?Collection $entities): ?array
    {
        return $entities
            ? $entities->map(
                fn (PartnerService $entity) => self::forAnnouncementDashboard($entity->getService())
            )->toArray()
            : null;
    }
}
