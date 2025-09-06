<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Entity\Category;
use App\Entity\CurrencyRate;
use App\Entity\File;
use App\Entity\RealEstate;
use App\Enum\DealType;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class RealEstateAnnouncementRequestDto
{
    public function __construct(
        #[Groups(['create'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[Exists(RealEstate::class, groups: ['create'])]
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $realEstateId,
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
                new Assert\Range(min: -180, max: 180, groups: ['create', 'update']),
            ],
            'latitude' => [
                new Assert\NotBlank(groups: ['create', 'update']),
                new Assert\Type(type: 'numeric', groups: ['create', 'update']),
                new Assert\Range(min: -90, max: 90, groups: ['create', 'update']),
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
        #[Assert\Positive(groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 1000000000, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'number',
            format: 'float',
            description: 'Area of the real estate in square meters',
            example: 100.5
        )]
        public ?float $area,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Positive(groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 1000000000, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'number',
            format: 'float',
            nullable: true,
            description: 'Land area in square meters',
            example: 200.5
        )]
        public ?float $landArea,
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
            description: 'Surrounding objects',
            example: ['School', 'Metro', 'Park']
        )]
        public ?array $surroundingObjects,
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
            description: 'Details',
            example: ['1998-yil qurilgan', 'Lift mavjud']
        )]
        public ?array $details,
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
            description: 'Infrastructures',
            example: ["Elektr ta'minoti", "Gaz ta'minoti"]
        )]
        public ?array $infrastructures,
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
            description: 'Additional facilities',
            example: ['Shahsiy avtoturargoh', "Bolalar o'yingohi"]
        )]
        public ?array $additionalFacility,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Url(groups: ['create', 'update'])]
        #[Exists(File::class, field: 'fileName', groups: ['create', 'update'])]
        #[OA\Property(
            type: 'string',
            format: 'uri',
            description: 'Link to the planning image',
            example: 'https://example.com/planning-image.jpg'
        )]
        public ?string $planningImage,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 100, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'integer',
            description: 'Number of floors in the building',
            example: 10
        )]
        public ?int $floorCount,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 100, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'integer',
            description: 'Floor number of the apartment',
            example: 10
        )]
        public ?int $floor,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 100, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'integer',
            description: 'Number of rooms in the apartment',
            example: 3
        )]
        public ?int $roomCount,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Range(min: 0, max: 20, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'integer',
            description: 'Count of gates in the building',
            example: 2
        )]
        public ?int $gateCount,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Length(min: 0, max: 255, groups: ['create', 'update'])]
        #[OA\Property(
            type: 'string',
            description: 'Type of the building',
            example: 'Office'
        )]
        public ?string $bussinessType,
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
            description: 'Building materials',
            example: ['Keramika', "G'isht", 'Gazoblok']
        )]
        public ?array $buildingMaterials,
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
            description: 'Building style',
            example: ['Klassik', 'Modern']
        )]
        public ?array $buildingStyle,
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
            description: 'Home details',
            example: ['Torets', 'Balkon', 'Studiya']
        )]
        public ?array $homeDetails,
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
            description: 'House details',
            example: ['Lift mavjud', 'Garaj mavjud']
        )]
        public ?array $houseDetails,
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
            description: 'Home plan',
            example: ['2 ta mehmonxona', '1 ta oshxona', '1 ta balkon', '1 ta torets']
        )]
        public ?array $homePlan,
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
            description: 'Home equipment',
            example: ['Remonttalab', 'mebelsiz']
        )]
        public ?array $equipment,
        #[Groups(['create', 'update'])]
        #[Assert\Choice(choices: CurrencyRate::CURRENCY_TYPES, groups: ['create', 'update'])]
        public ?string $currency = CurrencyRate::UZS,
    ) {}
}
