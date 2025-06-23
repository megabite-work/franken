<?php

declare(strict_types=1);

namespace App\Dto\UserFavorite;

use App\Dto\Announcement\AnnouncementQueryDto;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserFavoriteRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'Title', nullable: true)]
        public ?string $title,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Valid(groups: ['create', 'update'])]
        #[OA\Property(type: 'object', nullable: true)]
        public ?AnnouncementQueryDto $filter,
        #[Groups(['update'])]
        #[Assert\NotBlank(groups: ['update'])]
        #[Assert\Type(type: ['bool'], groups: ['update'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive = true,
        #[Groups(['create', 'update'])]
        #[Assert\Type(type: ['bool', 'null'], groups: ['create', 'update'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $autoNotify = true,
    ) {
    }
}
