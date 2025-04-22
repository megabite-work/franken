<?php

declare(strict_types=1);

namespace App\Dto\UserFavorite;

use App\Entity\UserFavorite;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserFavoriteQueryDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Choice(choices: UserFavorite::TYPES)]
        public string $type,
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $title = null,
        #[Assert\Type(type: ['bool'])]
        public ?bool $isActive = null,
        #[Assert\Type(type: ['bool'])]
        public ?bool $autoNotify = null,
        public ?bool $isSearch = null,
    ) {}
}
