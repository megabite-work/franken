<?php

declare(strict_types=1);

namespace App\Dto\UserCarAnnouncement;

use App\Entity\Category;
use App\Entity\CurrencyRate;
use App\Entity\Service;
use App\Entity\UserCar;
use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserCarAnnouncementRequestDto
{
    public function __construct(
        #[Groups(['create'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[Exists(UserCar::class, groups: ['create'])]
        public ?int $userCarId,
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
        public ?array $images = [],
        #[Groups(['create', 'update'])]
        public ?array $videos = [],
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
        #[Groups(['create', 'update'])]
        #[Assert\Choice(choices: CurrencyRate::CURRENCY_TYPES, groups: ['create', 'update'])]
        public ?string $currency = CurrencyRate::UZS,
    ) {}
}
