<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AttributeQueryDto
{
    public function __construct(
        #[Exists('App\Entity\Category')]
        public ?int $categoryId = null,
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $title = null,
        #[Assert\Choice(choices: ['text', 'number', 'date', 'checkbox', 'select'])]
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $type = null,
        #[Assert\Type(type: ['bool'])]
        public bool $withAttributeValues = false,
        #[Assert\Type(type: ['bool'])]
        public bool $withCategories = false,
    ) {}
}
