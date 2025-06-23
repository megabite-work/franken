<?php

declare(strict_types=1);

namespace App\Dto\Location;

use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class LocationRequestDto
{
    public function __construct(
        #[Groups(['update'])]
        #[Assert\NotNull(groups: ['update'])]
        public bool $isActive = true,
    ) {
    }
}
