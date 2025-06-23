<?php

declare(strict_types=1);

namespace App\Dto\Category;

use App\Entity\Category;
use App\Enum\AnnouncementType;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CategoryRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Exists(Category::class, groups: ['create', 'update'])]
        public ?int $parentId,
        #[Groups(['create', 'update'])]
        #[Assert\Collection(
            fields: [
                'uz' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'ru' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'uzc' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'object', example: ['uz' => 'nomlanishi', 'ru' => 'название', 'uzc' => 'title'])]
        public array $title,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Choice(callback: [AnnouncementType::class, 'values'])]
        #[OA\Property(type: 'string', enum: AnnouncementType::class)]
        public string $type,
    ) {
    }
}
