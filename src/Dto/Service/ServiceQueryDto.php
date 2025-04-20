<?php

declare(strict_types=1);

namespace App\Dto\Service;

use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ServiceQueryDto
{
    public function __construct(
        #[Exists('App\Entity\Category')]
        public ?int $categoryId = null,
        #[Assert\Length(max: 255)]
        public ?string $title = null,
        public ?bool $isMain = null,
        public ?bool $isActive = null,
        public ?bool $withTrashed = null,
    ) {}
}
