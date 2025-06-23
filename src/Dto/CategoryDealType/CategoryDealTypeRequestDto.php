<?php

declare(strict_types=1);

namespace App\Dto\CategoryDealType;

use App\Entity\Category;
use App\Enum\DealType;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CategoryDealTypeRequestDto
{
    public function __construct(
        #[Groups(['upsert'])]
        #[Assert\NotBlank(groups: ['upsert'])]
        #[Exists(Category::class, groups: ['upsert'])]
        public int $categoryId,
        #[Groups(['upsert'])]
        #[Assert\NotBlank(groups: ['upsert'])]
        #[Assert\Choice(callback: [DealType::class, 'values'], groups: ['upsert'])]
        #[OA\Property(type: 'string', enum: DealType::class)]
        public string $dealType,
        #[Groups(['upsert'])]
        #[Assert\NotNull(groups: ['upsert'])]
        public bool $isActive = false,
    ) {
    }
}
