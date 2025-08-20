<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Entity\Attribute;
use App\Entity\AttributeCategoryDealType;
use App\Entity\Category;
use App\Enum\DealType;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AttributeRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[Exists(Category::class, groups: ['create', 'update'])]
        public ?int $categoryId,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[Assert\Choice(callback: [DealType::class, 'values'], groups: ['create', 'update'])]
        public ?string $dealType,
        #[Groups(['create', 'update'])]
        #[Assert\Collection(
            fields: [
                'uz' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'ru' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'uzc' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'object', example: ['uz' => 'nomlanishi', 'ru' => 'название', 'uzc' => 'title'])]
        public array $title,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[Assert\Choice(choices: Attribute::TYPES, groups: ['create', 'update'])]
        public string $type,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        public ?int $position,
        #[Groups(['create', 'update'])]
        #[Assert\NotNull(groups: ['create', 'update'])]
        #[Assert\Type(type: 'bool', groups: ['create', 'update'])]
        public ?bool $isActive,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Choice(choices: AttributeCategoryDealType::TYPES, groups: ['create', 'update'])]
        public ?string $viewType,
        #[Groups(['create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Collection(
                    fields: [
                        'uz' => [new Assert\NotBlank(allowNull: true, groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                        'ru' => [new Assert\NotBlank(allowNull: true, groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                        'uzc' => [new Assert\NotBlank(allowNull: true, groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                    ],
                    groups: ['create', 'update']
                ),
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'object', example: ['uz' => 'qiymati', 'ru' => 'значение', 'uzc' => 'attribute-value']))]
        public ?array $attributeValues,
        #[Groups(['create', 'update'])]
        public ?bool $hasOther = false,
        #[Groups(['create', 'update'])]
        public ?bool $hasComment = false,
        #[Groups(['create', 'update'])]
        public ?bool $isMultipleSelect = false,
    ) {
    }
}
