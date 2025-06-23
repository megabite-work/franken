<?php

declare(strict_types=1);

namespace App\Dto\Banner;

use App\Entity\File;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class BannerRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'Lorem ipsum dolor sit amet.')]
        public string $title,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[Assert\Url(groups: ['create', 'update'])]
        #[OA\Property(type: 'string', format: 'uri', example: 'https://example.com')]
        public string $link,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Exists(File::class, field: 'path', groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'https://via.placeholder.com/150')]
        public string $image,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Positive(groups: ['create', 'update'])]
        public int $sort,
        #[Groups(['create', 'update'])]
        #[OA\Property(type: 'boolean', example: false)]
        public ?bool $isActive = true,
    ) {
    }
}
