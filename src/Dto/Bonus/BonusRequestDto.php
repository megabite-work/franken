<?php

declare(strict_types=1);

namespace App\Dto\Bonus;

use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class BonusRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'bonus')]
        public string $title,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'bonus_key')]
        public string $key,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: '100')]
        public string $value,
    ) {}
}
