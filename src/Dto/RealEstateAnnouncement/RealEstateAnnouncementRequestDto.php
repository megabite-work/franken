<?php

declare(strict_types=1);

namespace App\Dto\RealEstateAnnouncement;

use App\Entity\CurrencyRate;
use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class RealEstateAnnouncementRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Exists('App\Entity\Category', groups: ['create', 'update'])]
        public ?int $categoryId,
        #[Groups(['create', 'update'])]
        #[Exists('App\Entity\Service', groups: ['create', 'update'])]
        public ?int $serviceId,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Collection(fields: [
            CurrencyRate::UZS => [new Assert\PositiveOrZero(groups: ['create', 'update'])],
            CurrencyRate::USD => [new Assert\PositiveOrZero(groups: ['create', 'update'])]
        ], groups: ['create', 'update'])]
        public array $price,
        #[Groups(['create', 'update'])]
        public ?array $images,
        #[Groups(['create', 'update'])]
        public ?array $videos,
        #[Groups(['create', 'update'])]
        public ?array $address,
        #[Groups(['create', 'update'])]
        public ?float $area,
        #[Groups(['update'])]
        public ?int $views,
        #[Groups(['create', 'update'])]
        public ?int $status,
        #[Groups(['create', 'update'])]
        public ?array $surroundingObjects,
        #[Groups(['create', 'update'])]
        public ?array $priceOptions,
        #[Groups(['create', 'update'])]
        public ?array $details,
        #[Groups(['create', 'update'])]
        public ?array $infrastructures,
        #[Groups(['create', 'update'])]
        public ?array $additionalFacility,
        #[Groups(['create', 'update'])]
        public ?string $planningImage,
        #[Groups(['create', 'update'])]
        public ?int $floorCount,
        #[Groups(['create', 'update'])]
        public ?int $floor,
        #[Groups(['create', 'update'])]
        public ?int $roomCount,
        #[Groups(['create', 'update'])]
        public ?int $gateCount,
        #[Groups(['create', 'update'])]
        public ?float $landArea,
        #[Groups(['create', 'update'])]
        public ?string $bussinessType,
        #[Groups(['create', 'update'])]
        public ?array $buildingMaterials,
        #[Groups(['create', 'update'])]
        public ?array $buildingStyle,
        #[Groups(['create', 'update'])]
        public ?array $homeDetails,
        #[Groups(['create', 'update'])]
        public ?array $homePlan,
        #[Groups(['create', 'update'])]
        public ?array $equipment,
        #[Groups(['create', 'update'])]
        #[Assert\Choice(choices: CurrencyRate::CURRENCY_TYPES, groups: ['create', 'update'])]
        public ?string $currency = CurrencyRate::UZS,
    ) {}
}
