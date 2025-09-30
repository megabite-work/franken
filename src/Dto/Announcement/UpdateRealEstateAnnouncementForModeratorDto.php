<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Entity\File;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UpdateRealEstateAnnouncementForModeratorDto
{
    public function __construct(
        #[Groups(['update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['update'])]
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
                            new Assert\NotBlank(groups: ['update']),
                            new Assert\Length(max: 255, groups: ['update']),
                            new Assert\Choice(choices: ['main', 'room', 'other'], groups: ['update']),
                        ], groups: ['update']),
                        'url' => new Assert\Required([
                            new Assert\NotBlank(groups: ['update']),
                            new Assert\Url(groups: ['update']),
                            new Exists(File::class, field: 'path', groups: ['update']),
                        ], groups: ['update']),
                        'title' => new Assert\Optional([
                            new Assert\Length(max: 255, groups: ['update']),
                        ], groups: ['update']),
                    ],
                    groups: ['update']
                ),
            ]
        )]
        public ?array $images,
        #[Groups(['update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['update'])]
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
                            new Assert\NotBlank(allowNull: true, groups: ['update']),
                            new Assert\Length(max: 255, groups: ['update']),
                            new Assert\Choice(choices: ['main', 'room', 'other'], groups: ['update']),
                        ], groups: ['update']),
                        'url' => new Assert\Required([
                            new Assert\NotBlank(groups: ['update']),
                            new Assert\Url(groups: ['update']),
                            new Exists(File::class, field: 'path', groups: ['update']),
                        ], groups: ['update']),
                        'title' => new Assert\Optional([
                            new Assert\Length(max: 255, groups: ['update']),
                        ], groups: ['update']),
                    ],
                    groups: ['update']
                ),
            ]
        )]
        public ?array $videos,
        #[Groups(['update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['update'])]
        #[Assert\All(
            constraints: [
                new Assert\NotNull(groups: ['update']),
                new Assert\Length(min: 3, max: 255, groups: ['update']),
            ],
            groups: ['update']
        )]
        #[OA\Property(
            type: 'array',
            items: new OA\Items(type: 'string'),
            description: 'Price options',
            example: ['Ipoteka', 'Naqd', 'Nasiya']
        )]
        public ?array $priceOptions,
        #[Groups(['update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['update'])]
        #[Assert\All(
            constraints: [
                new Assert\NotNull(groups: ['update']),
                new Assert\Length(min: 3, max: 255, groups: ['update']),
            ],
            groups: ['update']
        )]
        #[OA\Property(
            type: 'array',
            items: new OA\Items(type: 'string'),
            description: 'Details',
            example: ['1998-yil qurilgan', 'Lift mavjud']
        )]
        public ?array $details,
        #[Groups(['update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['update'])]
        #[Assert\All(
            constraints: [
                new Assert\NotNull(groups: ['update']),
                new Assert\Length(min: 3, max: 255, groups: ['update']),
            ],
            groups: ['update']
        )]
        #[OA\Property(
            type: 'array',
            items: new OA\Items(type: 'string'),
            description: 'Building materials',
            example: ['Keramika', "G'isht", 'Gazoblok']
        )]
        public ?array $buildingMaterials,
    ) {}
}
