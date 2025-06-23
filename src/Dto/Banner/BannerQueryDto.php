<?php

declare(strict_types=1);

namespace App\Dto\Banner;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class BannerQueryDto
{
    public function __construct(
        #[Assert\Length(max: 255)]
        public ?string $title = null,
        public ?bool $isActive = null,
    ) {
    }
}
