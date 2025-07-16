<?php

declare(strict_types=1);

namespace App\Dto\Service;

use App\Entity\Service;
use App\Enum\AnnouncementType;

final readonly class ServiceForAdminDto
{
    public function __construct(
        public ?int $id,
        public ?AnnouncementType $announcementType,
        public ?array $title,
        public ?string $image,
        public ?array $description,
        public ?float $price,
        public ?string $priceOption,
        public ?string $type,
        public ?string $typeName,
        public ?int $sort,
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
}
