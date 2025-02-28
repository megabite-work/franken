<?php

declare(strict_types=1);

namespace App\Dto\Attribute;

use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;;

final readonly class AttributeRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Exists('App\Entity\Category', groups: ['create', 'update'])]
        public ?int $categoryId,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        public string $titleUz,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        public string $titleRu,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        public string $titleEn,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[Assert\Choice(choices: ['text', 'number', 'date', 'checkbox', 'select'])]
        public string $type,
        #[Assert\All(
            constraints: [
                new Assert\Collection(
                    fields: [
                        'value_uz' => [new Assert\NotBlank(allowNull: true, groups: ['create']), new Assert\Length(max: 255, groups: ['create'])],
                        'value_ru' => [new Assert\NotBlank(allowNull: true, groups: ['create']), new Assert\Length(max: 255, groups: ['create'])],
                        'value_en' => [new Assert\NotBlank(allowNull: true, groups: ['create']), new Assert\Length(max: 255, groups: ['create'])],
                    ],
                    groups: ['create']
                )
            ],
            groups: ['create']
        )]
        public ?array $values = [],
    ) {}

    public function getTitle(): array
    {
        return ['uz' => $this->titleUz, 'ru' => $this->titleRu, 'en' => $this->titleEn];
    }

    public function getValues(): ?array
    {
        if (empty($this->values)) {
            return null;
        }

        return array_map(
            fn($value) => ['uz' => $value['value_uz'], 'ru' => $value['value_ru'], 'en' => $value['value_en']],
            $this->values
        );
    }
}
