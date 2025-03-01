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
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $title = null,
        #[Assert\Type(type: ['bool'])]
        public ?bool $isMain = false,
        #[Assert\Type(type: ['bool'])]
        public ?bool $withCategories = false,
    ) {}
}
