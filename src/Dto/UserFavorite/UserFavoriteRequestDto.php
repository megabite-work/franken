<?php

declare(strict_types=1);

namespace App\Dto\UserFavorite;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Entity\UserFavorite;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;


final readonly class UserFavoriteRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Choice(choices: UserFavorite::TYPES, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: UserFavorite::TYPE_USER_CAR)]
        public string $type,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        #[OA\Property(type: 'integer', example: 1, nullable: true)]
        public ?int $announcementId,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'Title', nullable: true)]
        public ?string $title,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Valid(groups: ['create', 'update'])]
        #[OA\Property(type: 'object', nullable: true, oneOf: [
            new OA\Schema(ref: RealEstateAnnouncementQueryDto::class),
            new OA\Schema(ref: UserCarAnnouncementQueryDto::class),
        ])]
        public ?UserFavoriteFilterInterface $filter,
        #[Groups(['update'])]
        #[Assert\NotBlank(groups: ['update'])]
        #[Assert\Type(type: ['bool'], groups: ['update'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive = true,
        #[Groups(['create', 'update'])]
        #[Assert\Type(type: ['bool', 'null'], groups: ['create', 'update'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $autoNotify = true,
    ) {}
}
