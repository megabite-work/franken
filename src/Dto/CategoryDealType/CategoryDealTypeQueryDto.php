<?php

declare(strict_types=1);

namespace App\Dto\CategoryDealType;

use App\Entity\Category;
use App\Enum\DealType;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CategoryDealTypeQueryDto
{
    public function __construct(
        #[Exists(Category::class)]
        public ?int $categoryId = null,
        #[Assert\Choice(callback: [DealType::class, 'values'])]
        public ?string $dealType = null,
        #[Assert\Type(['boolean', 'null'])]
        public ?bool $isActive = null,
    ) {
    }
}
