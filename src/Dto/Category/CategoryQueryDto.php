<?php

declare(strict_types=1);

namespace App\Dto\Category;

use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CategoryQueryDto
{
    public function __construct(
        #[Exists('App\Entity\Category', groups: ['create', 'update'])]
        public ?int $parentId = null,
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $title = null,
        #[Assert\Type(type: ['bool'])]
        public bool $withParent = false,
        #[Assert\Type(type: ['bool'])]
        public bool $withChildrens = false,
    ) {}
}
