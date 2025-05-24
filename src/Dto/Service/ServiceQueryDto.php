<?php

declare(strict_types=1);

namespace App\Dto\Service;

use App\Entity\Category;
use App\Entity\Service;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ServiceQueryDto
{
    public function __construct(
        #[Exists(Category::class)]
        public ?int $categoryId = null,
        #[Assert\Length(max: 255)]
        public ?string $title = null,
        #[Assert\Choice(choices: [Service::TYPE_MAIN, Service::TYPE_MANAGEMENT, Service::TYPE_SALE, Service::TYPE_INTERNAL])]
        public ?string $type = null,
        public ?bool $isActive = null,
        public ?bool $withTrashed = null,
    ) {}
}
