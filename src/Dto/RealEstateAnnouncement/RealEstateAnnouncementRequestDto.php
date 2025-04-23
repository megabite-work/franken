<?php

declare(strict_types=1);

namespace App\Dto\RealEstateAnnouncement;

use App\Entity\Category;
use App\Entity\CurrencyRate;
use App\Entity\RealEstate;
use App\Entity\Service;
use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class RealEstateAnnouncementRequestDto
{
    public function __construct(
        #[Groups(['create'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[Exists(RealEstate::class, groups: ['create'])]
        public ?int $realEstateId,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Exists(Category::class, groups: ['create', 'update'])]
        public ?int $categoryId,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Exists(Service::class, groups: ['create', 'update'])]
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
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Collection(fields: [
            'region' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(min: 5, max: 255, groups: ['create', 'update'])],
            'district' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(min: 5, max: 255, groups: ['create', 'update'])],
            'street' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(min: 5, max: 255, groups: ['create', 'update'])],
            'home' => [new Assert\Length(max: 255, groups: ['create', 'update'])],
            'flat' => [new Assert\Length(max: 255, groups: ['create', 'update'])],
        ], groups: ['create', 'update'])]
        public ?array $address,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Collection(fields: [
            'longitude' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Type(type: 'numeric', groups: ['create', 'update']), new Assert\Range(min: -90, max: 90, groups: ['create', 'update'])],
            'latitude' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Type(type: 'numeric', groups: ['create', 'update']), new Assert\Range(min: -180, max: 180, groups: ['create', 'update'])],
        ], groups: ['create', 'update'])]
        public ?array $location,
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
