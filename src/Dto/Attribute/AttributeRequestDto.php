<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AttributeRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Exists('App\Entity\Category', groups: ['create', 'update'])]
        public ?int $categoryId,
        #[Groups(['create', 'update'])]
        #[Assert\Collection(
            fields: [
                'uz' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'ru' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'en' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'object', example: ['uz' => 'nomlanishi', 'ru' => 'название', 'en' => 'title'])]
        public array $title,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[Assert\Choice(choices: ['text', 'number', 'date', 'checkbox', 'select'])]
        public string $type,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        public ?int $order,
        #[Groups(['create'])]
        #[Assert\All(
            constraints: [
                new Assert\Collection(
                    fields: [
                        'uz' => [new Assert\NotBlank(allowNull: true, groups: ['create']), new Assert\Length(max: 255, groups: ['create'])],
                        'ru' => [new Assert\NotBlank(allowNull: true, groups: ['create']), new Assert\Length(max: 255, groups: ['create'])],
                        'en' => [new Assert\NotBlank(allowNull: true, groups: ['create']), new Assert\Length(max: 255, groups: ['create'])],
                    ],
                    groups: ['create']
                )
            ],
            groups: ['create']
        )]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'object', example: ['uz' => 'qiymati', 'ru' => 'значение', 'en' => 'attribute-value']))]
        public ?array $attributeValues,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Type(type: ['bool'])]
        public bool $hasOther = false,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Type(type: ['bool'])]
        public bool $hasComment = false,
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Type(type: ['bool'])]
        public bool $isMultipleSelect = false,
    ) {}
}
