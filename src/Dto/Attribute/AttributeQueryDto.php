<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Doctrine\Paginator\Paginator;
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
        #[Assert\Type(type: ['string'])]
        #[Assert\Choice(choices: ['ASC', 'DESC'])]
        public string $sort = 'ASC',
        #[Assert\Positive]
        public int $page = 1,
        #[Assert\Positive]
        public int $perPage = Paginator::ITEMS_PER_PAGE,
    ) {}
}
