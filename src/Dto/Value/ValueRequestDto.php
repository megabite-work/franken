<?php

declare(strict_types=1);

namespace App\Dto\Value;

use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;;

final readonly class ValueRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Exists('App\Entity\Attribute', groups: ['create', 'update'])]
        public ?int $attributeId,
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
    ) {}

    public function getTitle(): array
    {
        return ['uz' => $this->titleUz, 'ru' => $this->titleRu, 'en' => $this->titleEn];
    }
}
