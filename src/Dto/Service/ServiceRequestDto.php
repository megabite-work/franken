<?php

declare(strict_types=1);

namespace App\Dto\Service;

use App\Entity\File;
use App\Entity\Service;
use App\Enum\AnnouncementType;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ServiceRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Choice(callback: [AnnouncementType::class, 'values'], groups: ['create', 'update'])]
        #[OA\Property(type: 'string', enum: AnnouncementType::class)]
        public ?string $announcementType,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Collection(
            fields: [
                'uz' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'ru' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'uzc' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'object', example: ['uz' => 'xizmat', 'ru' => 'сервис', 'uzc' => 'service'])]
        public ?array $title,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Collection(
            fields: [
                'uz' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'ru' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'uzc' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'object', example: ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'])]
        public ?array $description,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Exists(File::class, field: 'path', groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'https://via.placeholder.com/150')]
        public ?string $image,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: '10000')]
        public ?string $price,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Choice(choices: Service::TYPES, groups: ['create', 'update'])]
        #[OA\Property(enum: Service::TYPES, example: Service::TYPE_MANAGEMENT)]
        public string $type,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Positive(groups: ['create', 'update'])]
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $sort,
        #[Groups(['create', 'update'])]
        #[OA\Property(type: 'boolean', example: false)]
        public ?bool $isActive = false,
    ) {
    }
}
