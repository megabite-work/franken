<?php

declare(strict_types=1);

namespace App\Dto\Location;

use App\Entity\Location;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class LocationQueryDto
{
    public function __construct(
        #[Exists(Location::class)]
        public ?int $parentId = null,
        #[Assert\Length(max: 255)]
        public ?string $title = null,
        #[Assert\Length(max: 10)]
        public ?string $code = null,
        public ?bool $isActive = null,
    ) {
    }
}
