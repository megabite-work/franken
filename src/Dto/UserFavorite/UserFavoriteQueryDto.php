<?php

declare(strict_types=1);

namespace App\Dto\UserFavorite;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserFavoriteQueryDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Choice(choices: ['transport', 'real-estate'])]
        public string $type,
        #[Assert\NotBlank(allowNull: true)]
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $title = null,
        #[Assert\Type(type: ['bool'])]
        public ?bool $isActive = true,
    ) {}
}
