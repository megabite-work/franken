<?php

declare(strict_types=1);

namespace App\Dto\CategoryServiceEntity;

use App\Entity\Category;
use App\Entity\Service;
use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CategoryServiceEntityRequestDto
{
    public function __construct(
        #[Groups(['upsert'])]
        #[Assert\NotBlank(groups: ['upsert'])]
        #[Exists(Category::class, groups: ['upsert'])]
        public int $categoryId,
        #[Groups(['upsert'])]
        #[Assert\NotBlank(groups: ['upsert'])]
        #[Exists(Service::class, groups: ['upsert'])]
        public int $serviceId,
        #[Groups(['upsert'])]
        #[Assert\NotNull(groups: ['upsert'])]
        public bool $isActive = false,
    ) {}
}
