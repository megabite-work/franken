<?php

declare(strict_types=1);

namespace App\Dto\UserCarAnnouncement;

use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserCarAnnouncementRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Exists('App\Entity\Category', groups: ['create', 'update'])]
        public ?int $categoryId,
        #[Groups(['create', 'update'])]
        #[Exists('App\Entity\Service', groups: ['create', 'update'])]
        public ?int $serviceId,
        #[Groups(['create', 'update'])]
        public float $price = 0,
        #[Groups(['create', 'update'])]
        public ?array $images = [],
        #[Groups(['create', 'update'])]
        public ?array $videos = [],
        #[Groups(['create', 'update'])]
        public ?array $address = [],
        #[Groups(['update'])]
        public ?int $views = 0,
        #[Groups(['create', 'update'])]
        public ?int $status = 0,
        #[Groups(['create', 'update'])]
        public ?array $priceOptions = [],
        #[Groups(['create', 'update'])]
        public ?array $details = [],
        #[Groups(['create', 'update'])]
        public ?array $fuelType = [],
        #[Groups(['create', 'update'])]
        public ?float $engineSize = 0,
        #[Groups(['create', 'update'])]
        public ?string $engineType = null,
        #[Groups(['create', 'update'])]
        public ?string $transmission = null,
        #[Groups(['create', 'update'])]
        public ?string $bodyType = null,
        #[Groups(['create', 'update'])]
        public ?int $manufacturingYear = null,
        #[Groups(['create', 'update'])]
        public ?string $color = null,
        #[Groups(['create', 'update'])]
        public ?string $state = null,
        #[Groups(['create', 'update'])]
        public ?int $drivenKm = null,
    ) {}
}
