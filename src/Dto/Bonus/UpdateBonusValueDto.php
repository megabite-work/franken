<?php

declare(strict_types=1);

namespace App\Dto\Bonus;

use App\Entity\Bonus;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UpdateBonusValueDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Exists(Bonus::class)]
        #[OA\Property(type: 'integer', example: 1)]
        public int $id,
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        #[OA\Property(type: 'string', example: '100')]
        public string $value,
    ) {}
}
