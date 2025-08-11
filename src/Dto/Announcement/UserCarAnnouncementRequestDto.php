<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Entity\Category;
use App\Entity\CurrencyRate;
use App\Entity\File;
use App\Entity\UserCar;
use App\Enum\DealType;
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
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $userCarId,
        #[Groups(['create'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[Exists(Category::class, groups: ['create'])]
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $categoryId,
        #[Groups(['create'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[OA\Property(type: 'string', enum: DealType::class)]
        #[Assert\Choice(callback: [DealType::class, 'values'], groups: ['create'])]
        public ?string $dealType,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Collection(
            fields: [
                CurrencyRate::UZS => [new Assert\Optional(groups: ['create', 'update']), new Assert\PositiveOrZero(groups: ['create', 'update'])],
                CurrencyRate::USD => [new Assert\Optional(groups: ['create', 'update']), new Assert\PositiveOrZero(groups: ['create', 'update'])],
            ],
            groups: ['create', 'update'],
            allowMissingFields: true
        )]
        #[OA\Property(type: 'object', properties: [
            new OA\Property(property: CurrencyRate::UZS, type: 'number', nullable: true),
            new OA\Property(property: CurrencyRate::USD, type: 'number', nullable: true),
        ])]
        public array $price,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Collection(fields: [
            'region' => [
                new Assert\NotBlank(groups: ['create', 'update']),
                new Assert\Length(min: 5, max: 255, groups: ['create', 'update']),
            ],
            'district' => [
                new Assert\NotBlank(groups: ['create', 'update']),
                new Assert\Length(min: 5, max: 255, groups: ['create', 'update']),
            ],
            'street' => [
                new Assert\NotBlank(groups: ['create', 'update']),
                new Assert\Length(min: 5, max: 255, groups: ['create', 'update']),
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
                new Assert\Range(min: -90, max: 90, groups: ['create', 'update']),
            ],
            'latitude' => [
                new Assert\NotBlank(groups: ['create', 'update']),
                new Assert\Type(type: 'numeric', groups: ['create', 'update']),
                new Assert\Range(min: -180, max: 180, groups: ['create', 'update']),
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
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[OA\Property(
            type: 'array',
            items: new OA\Items(type: 'object', properties: [
                new OA\Property(property: 'subtype', type: 'string', nullable: false, description: 'Type of the image', example: 'main', enum: ['main', 'room', 'other']),
                new OA\Property(property: 'url', type: 'string', format: 'uri', description: 'URL of the image', example: 'https://example.com/image.jpg'),
                new OA\Property(property: 'title', type: 'string', nullable: true, description: 'Title of the image', example: 'Main Image'),
            ]),
        )]
        #[Assert\All(
            constraints: [
                new Assert\Collection(
                    fields: [
                        'subtype' => new Assert\Required([
                            new Assert\NotBlank(groups: ['create', 'update']),
                            new Assert\Length(max: 255, groups: ['create', 'update']),
                            new Assert\Choice(choices: ['main', 'room', 'other'], groups: ['create', 'update']),
                        ], groups: ['create', 'update']),
                        'url' => new Assert\Required([
                            new Assert\NotBlank(groups: ['create', 'update']),
                            new Assert\Url(groups: ['create', 'update']),
                            new Exists(File::class, field: 'path', groups: ['create', 'update']),
                        ], groups: ['create', 'update']),
                        'title' => new Assert\Optional([
                            new Assert\Length(max: 255, groups: ['create', 'update']),
                        ], groups: ['create', 'update']),
                    ],
                    groups: ['create', 'update']
                ),
            ]
        )]
        public ?array $images,
        #[Groups(['create', 'update'])]
        #[OA\Property(
            type: 'array',
            items: new OA\Items(type: 'object', properties: [
                new OA\Property(property: 'subtype', type: 'string', nullable: true, description: 'Type of the video', example: 'main', enum: ['main', 'room', 'other']),
                new OA\Property(property: 'url', type: 'string', format: 'uri', description: 'URL of the video', example: 'https://example.com/video.mp4'),
                new OA\Property(property: 'title', type: 'string', nullable: true, description: 'Title of the video', example: 'Main video'),
            ])
        )]
        #[Assert\All(
            constraints: [
                new Assert\Collection(
                    fields: [
                        'subtype' => new Assert\Optional([
                            new Assert\NotBlank(allowNull: true, groups: ['create', 'update']),
                            new Assert\Length(max: 255, groups: ['create', 'update']),
                            new Assert\Choice(choices: ['main', 'room', 'other'], groups: ['create', 'update']),
                        ], groups: ['create', 'update']),
                        'url' => new Assert\Required([
                            new Assert\NotBlank(groups: ['create', 'update']),
                            new Assert\Url(groups: ['create', 'update']),
                            new Exists(File::class, field: 'path', groups: ['create', 'update']),
                        ], groups: ['create', 'update']),
                        'title' => new Assert\Optional([
                            new Assert\Length(max: 255, groups: ['create', 'update']),
                        ], groups: ['create', 'update']),
                    ],
                    groups: ['create', 'update']
                ),
            ]
        )]
        public ?array $videos,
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
        public ?array $priceOptions,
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
            example: ['Leather seats', 'Sunroof', 'Bluetooth']
        )]
        public ?array $details,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\NotNull(groups: ['create', 'update']),
                new Assert\Length(min: 3, max: 255, groups: ['create', 'update']),
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['Petrol', 'Electric'])]
        public ?array $fuelType,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 1000, groups: ['create', 'update'])]
        #[OA\Property(type: 'number', format: 'float', example: 2.0)]
        public ?float $engineSize,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'V6')]
        public ?string $engineType,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'Automatic')]
        public ?string $transmission,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'Sedan')]
        public ?string $bodyType,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Range(min: 1900, max: 2100, groups: ['create', 'update'])]
        #[OA\Property(type: 'integer', example: 2020)]
        public ?int $manufacturingYear,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'Red')]
        public ?string $color,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'New')]
        public ?string $state,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 1000000, groups: ['create', 'update'])]
        #[OA\Property(type: 'integer', example: 15000)]
        public ?int $drivenKm,
        #[Groups(['create', 'update'])]
        #[Assert\Choice(choices: CurrencyRate::CURRENCY_TYPES, groups: ['create', 'update'])]
        public ?string $currency = CurrencyRate::UZS,
    ) {
    }
}
