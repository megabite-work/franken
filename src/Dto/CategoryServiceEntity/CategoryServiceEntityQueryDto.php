<?php

declare(strict_types=1);

namespace App\Dto\CategoryServiceEntity;

use App\Entity\Category;
use App\Entity\Service;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CategoryServiceEntityQueryDto
{
    public function __construct(
        #[Exists(Category::class)]
        public ?int $categoryId = null,
        #[Exists(Service::class)]
        public ?int $serviceId = null,
        #[Assert\Length(max: 255)]
        public ?bool $isActive = null,
    ) {}
}
