<?php

declare(strict_types=1);

namespace App\Dto\Category;

use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CategoryQueryDto
{
    public function __construct(
        #[Exists('App\Entity\Category')]
        public ?int $parentId = null,
        #[Assert\Length(max: 255)]
        public ?string $title = null,
        public ?bool $withParent = null,
        public ?bool $withChildrens = null,
        public ?bool $withTrashed = null,
    ) {}
}
