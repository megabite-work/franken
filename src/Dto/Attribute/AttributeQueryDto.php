<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Entity\AttributeCategoryDealType;
use App\Entity\Category;
use App\Enum\DealType;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AttributeQueryDto
{
    public function __construct(
        #[Exists(Category::class)]
        public int $categoryId,
        #[Assert\Choice(callback: [DealType::class, 'values'])]
        public ?string $dealType = null,
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $title = null,
        #[Assert\Choice(choices: AttributeCategoryDealType::TYPES)]
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $viewType = null,
        #[Assert\Type(type: ['bool', 'null'])]
        public ?bool $isActive = null,
    ) {
    }
}
