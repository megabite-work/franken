<?php

declare(strict_types=1);

namespace App\Dto\UserCarAnnouncement;

use App\Entity\Category;
use App\Entity\CurrencyRate;
use App\Entity\Service;
use App\Entity\UserCar;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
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
        #[OA\Property(type: 'object', properties: [
            new OA\Property(property: CurrencyRate::UZS, type: 'number'),
            new OA\Property(property: CurrencyRate::USD, type: 'number')
        ])]
        public array $price,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Collection(
                    fields: [
                        'url' => new Assert\Required([
                            new Assert\NotBlank(groups: ['create', 'update']),
                            new Assert\Url(groups: ['create', 'update'])
                        ], groups: ['create', 'update']),
                        'title' => new Assert\Optional([
                            new Assert\Length(max: 255, groups: ['create', 'update'])
                        ], groups: ['create', 'update']),
                    ],
                    groups: ['create', 'update']
                ),
            ]
        )]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'object', properties: [
            new OA\Property(property: 'url', type: 'string', format: 'uri', description: 'URL of the image', example: 'https://example.com/image.jpg'),
            new OA\Property(property: 'title', type: 'string', nullable: true, description: 'Title of the image', example: 'Main Image'),
        ]))]
        public ?array $images = [],
        #[Groups(['create', 'update'])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'object', properties: [
            new OA\Property(
                property: 'url',
                type: 'string',
                format: 'uri',
                description: 'URL of the video',
                example: 'https://example.com/video.mp4'
            ),
            new OA\Property(
                property: 'title',
                type: 'string',
                nullable: true,
                description: 'Title of the video',
                example: 'Main video'
            ),
        ]))]
        #[Assert\All(
            constraints: [
                new Assert\Collection(
                    fields: [
                        'url' => new Assert\Required([
                            new Assert\NotBlank(groups: ['create', 'update']),
                            new Assert\Url(groups: ['create', 'update'])
                        ], groups: ['create', 'update']),
                        'title' => new Assert\Optional([
                            new Assert\Length(max: 255, groups: ['create', 'update'])
                        ], groups: ['create', 'update']),
                    ],
                    groups: ['create', 'update']
                ),
            ]
        )]
        public ?array $videos = [],
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Collection(fields: [
            'region' => [
                new Assert\NotBlank(groups: ['create', 'update']),
                new Assert\Length(min: 5, max: 255, groups: ['create', 'update'])
            ],
            'district' => [
                new Assert\NotBlank(groups: ['create', 'update']),
                new Assert\Length(min: 5, max: 255, groups: ['create', 'update'])
            ],
            'street' => [
                new Assert\NotBlank(groups: ['create', 'update']),
                new Assert\Length(min: 5, max: 255, groups: ['create', 'update'])
            ],
            'home' => [new Assert\Length(max: 255, groups: ['create', 'update'])],
        ], groups: ['create', 'update'])]
        #[OA\Property(type: 'object', properties: [
            new OA\Property(property: 'region', type: 'string', description: 'Region name'),
            new OA\Property(property: 'district', type: 'string', description: 'District name'),
            new OA\Property(property: 'street', type: 'string', description: 'Street name'),
            new OA\Property(property: 'home', type: 'string', nullable: true, description: 'Home number'),
        ])]
        public ?array $address,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Collection(fields: [
            'longitude' => [
                new Assert\NotBlank(groups: ['create', 'update']),
                new Assert\Type(type: 'numeric', groups: ['create', 'update']),
                new Assert\Range(min: -90, max: 90, groups: ['create', 'update'])
            ],
            'latitude' => [
                new Assert\NotBlank(groups: ['create', 'update']),
                new Assert\Type(type: 'numeric', groups: ['create', 'update']),
                new Assert\Range(min: -180, max: 180, groups: ['create', 'update'])
            ],
        ], groups: ['create', 'update'])]
        #[OA\Property(type: 'object', properties: [
            new OA\Property(
                property: 'longitude',
                type: 'number',
                format: 'float',
                description: 'Longitude of the location',
                example: 74.123456
            ),
            new OA\Property(
                property: 'latitude',
                type: 'number',
                format: 'float',
                description: 'Latitude of the location',
                example: 40.123456
            ),
        ])]
        public ?array $location,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\NotNull(groups: ['create', 'update']),
                new Assert\Length(min: 3, max: 255, groups: ['create', 'update']),
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(
            type: 'array',
            items: new OA\Items(type: 'string'),
            description: 'Price options',
            example: ['Ipoteka', 'Naqd', 'Nasiya']
        )]
        public ?array $priceOptions = [],
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\NotNull(groups: ['create', 'update']),
                new Assert\Length(min: 3, max: 255, groups: ['create', 'update']),
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(
            type: 'array',
            items: new OA\Items(type: 'string'),
            description: 'Details',
            example: ['Leather seats', 'Sunroof', 'Bluetooth']
        )]
        public ?array $details = [],
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\NotNull(groups: ['create', 'update']),
                new Assert\Length(min: 3, max: 255, groups: ['create', 'update']),
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(
            type: 'array',
            items: new OA\Items(type: 'string'),
            description: 'Fuel types',
            example: ['Petrol', 'Electric']
        )]
        public ?array $fuelType = [],
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 1000, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'number',
            format: 'float',
            description: 'Engine size in liters',
            example: 2.0
        )]
        public ?float $engineSize = 0,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 255, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'string',
            description: 'Engine type',
            example: 'V6'
        )]
        public ?string $engineType = null,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 255, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'string',
            description: 'Transmission type',
            example: 'Automatic'
        )]
        public ?string $transmission = null,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 255, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'string',
            description: 'Body type',
            example: 'Sedan'
        )]
        public ?string $bodyType = null,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Range(min: 1900, max: 2100, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'integer',
            description: 'Manufacturing year',
            example: 2020
        )]
        public ?int $manufacturingYear = null,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 255, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'string',
            description: 'Color of the car',
            example: 'Red'
        )]
        public ?string $color = null,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 255, groups: ['create', 'update'])] 
        #[OA\Property(
            type: 'string',
            description: 'State of the car',
            example: 'New'
        )]
        public ?string $state = null,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 1000000, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'integer',
            description: 'Driven kilometers',
            example: 15000
        )]
        public ?int $drivenKm = null,
        #[Groups(['create', 'update'])]
        #[Assert\Choice(choices: CurrencyRate::CURRENCY_TYPES, groups: ['create', 'update'])]
        public ?string $currency = CurrencyRate::UZS,
    ) {}
}
