<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AttributeRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Exists('App\Entity\Category', groups: ['create', 'update'])]
        public ?int $categoryId,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[Assert\Choice(choices: ['text', 'number', 'date', 'checkbox', 'select'])]
        public string $type,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        public ?int $order,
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
        #[Groups(['create', 'update'])]
        #[Assert\Collection(
            fields: [
                'uz' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'ru' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'en' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
            ],
            groups: ['create', 'update']
        )]
        public array $title = ['uz' => 'nomlanishi', 'ru' => 'название', 'en' => 'title'],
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
        public ?array $values = [['uz' => null, 'ru' => null, 'en' => null]],
    ) {}

    public function getValues(): ?array
    {
        if (empty($this->values)) {
            return null;
        }

        return array_filter(array_map(
            function ($value) {
                if ($value['uz'] === null) {
                    return null;
                }

                return ['uz' => $value['uz'], 'ru' => $value['ru'], 'en' => $value['en']];
            },
            $this->values
        ));
    }
}
