<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Entity\AttributeCategoryService;
use App\Entity\Category;
use App\Entity\Service;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AttributeQueryDto
{
    public function __construct(
        #[Exists(Category::class)]
        public ?int $categoryId = null,
        #[Exists(Service::class)]
        public ?int $serviceId = null,
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $title = null,
        #[Assert\Choice(choices: ['text', 'number', 'date', 'checkbox', 'select'])]
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $type = null,
        #[Assert\Choice(choices: AttributeCategoryService::TYPES)]
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $viewType = null,
        #[Assert\Type(type: ['bool'])]
        public bool $withAttributeValues = false,
        #[Assert\Type(type: ['bool', 'null'])]
        public ?bool $isActive = null,
    ) {}
}
